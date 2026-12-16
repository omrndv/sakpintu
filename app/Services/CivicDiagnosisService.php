<?php

namespace App\Services;

use App\Models\CivicService;
use Illuminate\Support\Collection;

class CivicDiagnosisService
{
    public function __construct(
        private readonly GeminiService $gemini
    ) {}

    /**
     * Menganalisis keluhan warga berbahasa Indonesia alami menjadi
     * rantai layanan lintas-instansi terurut lengkap dengan peringatan aturan.
     */
    public function diagnose(string $query): array
    {
        $normalized = mb_strtolower(trim($query));
        $allServices = CivicService::orderBy('priority_order')->get()->keyBy('slug');

        if ($normalized === '') {
            return $this->emptyResult('');
        }

        $matchedSlugs = [];
        $alerts = [];
        $aiPowered = false;
        $aiSummary = null;

        // 1. Deteksi skenario khusus tingkat tinggi (Multi-Case & Aturan Kritis)
        if (str_contains($normalized, 'dompet hilang') || str_contains($normalized, 'kecopetan')) {
            $matchedSlugs[] = 'surat-kehilangan-polisi';
            $matchedSlugs[] = 'ktp-hilang';
            if (str_contains($normalized, 'sim')) {
                $matchedSlugs[] = 'sim-baru';
            }
            if (str_contains($normalized, 'stnk')) {
                $matchedSlugs[] = 'stnk-hilang';
            }
            if (! str_contains($normalized, 'sim') && ! str_contains($normalized, 'stnk')) {
                $matchedSlugs[] = 'sim-baru';
            }
            $alerts[] = [
                'type' => 'chain',
                'title' => 'Urutan Lintas-Instansi Terdeteksi',
                'message' => 'Untuk kasus dompet hilang, wajib urus STPLK di Polsek dan KTP-el di Disdukcapil terlebih dahulu sebelum ke Satpas/Samsat agar tidak ditolak loket.',
            ];
        }

        // Deteksi SIM mati lewat masa berlaku vs perpanjangan
        if (str_contains($normalized, 'sim')) {
            if (
                str_contains($normalized, 'mati') ||
                str_contains($normalized, 'telat') ||
                str_contains($normalized, 'lewat') ||
                str_contains($normalized, 'kedaluwarsa') ||
                str_contains($normalized, 'expired') ||
                str_contains($normalized, 'hilang')
            ) {
                $matchedSlugs[] = 'sim-baru';
                if (str_contains($normalized, 'mati') || str_contains($normalized, 'telat') || str_contains($normalized, 'lewat')) {
                    $alerts[] = [
                        'type' => 'rule',
                        'title' => 'Aturan Kritis SIM Lewat Masa Berlaku',
                        'message' => 'SIM yang terlambat diperpanjang meski 1 hari tidak dapat diperpanjang melalui SINAR/SIM Keliling - wajib mengikuti penerbitan SIM Baru di Satpas.',
                    ];
                }
            } elseif (str_contains($normalized, 'perpanjang')) {
                $matchedSlugs[] = 'sim-perpanjang';
            } else {
                $matchedSlugs[] = 'sim-baru';
            }
        }

        // Deteksi kata kunci per layanan dari database
        foreach ($allServices as $slug => $service) {
            foreach ($service->keywords ?? [] as $kw) {
                if (str_contains($normalized, mb_strtolower($kw))) {
                    if ($slug === 'sim-perpanjang' && in_array('sim-baru', $matchedSlugs, true)) {
                        continue;
                    }
                    $matchedSlugs[] = $slug;
                    break;
                }
            }
        }

        // Deteksi indikasi pungli di query
        $hasPungliCue = str_contains($normalized, 'pungli')
            || str_contains($normalized, 'calo')
            || str_contains($normalized, 'diminta')
            || str_contains($normalized, 'bayar mahal');

        // 2. Hybrid Gemini Semantic Extraction (for complex/nuanced queries when API key is configured)
        if ($this->gemini->isConfigured()) {
            $catalog = $allServices->map(fn (CivicService $s) => [
                'slug' => $s->slug,
                'name' => $s->name,
                'short_name' => $s->short_name,
            ])->values()->all();

            $aiResult = $this->gemini->extractDiagnosisIntent($query, $catalog);
            if ($aiResult !== null && ! empty($aiResult['slugs'])) {
                $aiPowered = true;
                $aiSummary = $aiResult['summary_note'] ?: null;

                foreach ($aiResult['slugs'] as $aiSlug) {
                    if ($aiSlug === 'sim-perpanjang' && in_array('sim-baru', $matchedSlugs, true)) {
                        continue;
                    }
                    if (! in_array($aiSlug, $matchedSlugs, true)) {
                        $matchedSlugs[] = $aiSlug;
                    }
                }

                if ($aiResult['is_pungli_concern']) {
                    $hasPungliCue = true;
                }
                if ($aiResult['is_sim_expired'] && ! collect($alerts)->contains('type', 'rule')) {
                    $alerts[] = [
                        'type' => 'rule',
                        'title' => 'Aturan Kritis SIM Lewat Masa Berlaku',
                        'message' => 'SIM yang terlambat diperpanjang meski 1 hari tidak dapat diperpanjang melalui SINAR/SIM Keliling - wajib mengikuti penerbitan SIM Baru di Satpas.',
                    ];
                }
            }
        }

        if ($hasPungliCue) {
            $alerts[] = [
                'type' => 'pungli',
                'title' => 'Terdeteksi Kekhawatiran Biaya / Pungli',
                'message' => 'Bandingkan nominal yang diminta dengan Tarif Resmi Negara di bawah, lalu gunakan Kalkulator Cek Pungli untuk membuat draft laporan resmi SP4N-LAPOR!.',
            ];
        }

        return $this->resolveChain($matchedSlugs, $allServices, $query, $alerts, $aiPowered, $aiSummary);
    }

    /**
     * Build an ordered service chain from an explicit list of selected service slugs
     * (used by the interactive document switcher on Lembar Siap ke Loket).
     *
     * @param  array<int, string>  $slugs
     */
    public function buildChainFromSlugs(array $slugs, string $queryLabel = ''): array
    {
        $allServices = CivicService::orderBy('priority_order')->get()->keyBy('slug');
        $validSlugs = array_values(array_filter(
            array_unique($slugs),
            fn (string $s) => $allServices->has($s)
        ));

        if (empty($validSlugs)) {
            return $this->emptyResult($queryLabel);
        }

        return $this->resolveChain($validSlugs, $allServices, $queryLabel ?: 'Pilihan Dokumen Terpilih', [], false, null);
    }

    /**
     * Shared prerequisite resolution and chain formatting.
     *
     * @param  array<int, string>  $matchedSlugs
     * @param  Collection<string, CivicService>  $allServices
     * @param  array<int, array<string, string>>  $alerts
     */
    private function resolveChain(
        array $matchedSlugs,
        Collection $allServices,
        string $query,
        array $alerts,
        bool $aiPowered,
        ?string $aiSummary
    ): array {
        $resolvedSlugs = array_values(array_unique($matchedSlugs));
        $addedPrerequisites = [];

        foreach ($resolvedSlugs as $slug) {
            $service = $allServices->get($slug);
            if (! $service) {
                continue;
            }
            foreach ($service->prerequisites ?? [] as $prereqSlug) {
                if ($prereqSlug === 'ktp-hilang' && ! in_array('ktp-hilang', $resolvedSlugs, true)) {
                    continue;
                }
                if (! in_array($prereqSlug, $resolvedSlugs, true) && $allServices->has($prereqSlug)) {
                    $resolvedSlugs[] = $prereqSlug;
                    $addedPrerequisites[] = $allServices->get($prereqSlug)->short_name;
                }
            }
        }

        if (! empty($addedPrerequisites)) {
            $alerts[] = [
                'type' => 'chain',
                'title' => 'Prasyarat Otomatis Ditambahkan',
                'message' => 'Sistem otomatis menambahkan '.implode(', ', array_unique($addedPrerequisites)).' di urutan awal karena menjadi syarat wajib sebelum layanan berikutnya.',
            ];
        }

        /** @var Collection<int, CivicService> $chain */
        $chain = collect($resolvedSlugs)
            ->map(fn (string $slug) => $allServices->get($slug))
            ->filter()
            ->sortBy('priority_order')
            ->values();

        if ($chain->count() > 1 && empty($alerts)) {
            $alerts[] = [
                'type' => 'chain',
                'title' => 'Urutan Prasyarat Lintas-Instansi',
                'message' => 'Selesaikan tahap prasyarat lebih dulu agar dokumen tidak ditolak di loket berikutnya. Pekerjaan tanpa ketergantungan dapat disiapkan paralel.',
            ];
        }

        return [
            'query' => $query,
            'chain' => $chain,
            'alerts' => $alerts,
            'total_official_fee' => $chain->sum('official_fee'),
            'is_multi_case' => $chain->count() > 1,
            'suggested_letter' => $chain->pluck('default_letter_template')->filter()->first(),
            'ai_powered' => $aiPowered,
            'ai_summary' => $aiSummary,
        ];
    }

    private function emptyResult(string $query): array
    {
        return [
            'query' => $query,
            'chain' => collect(),
            'alerts' => [],
            'total_official_fee' => 0,
            'is_multi_case' => false,
            'suggested_letter' => null,
            'ai_powered' => false,
            'ai_summary' => null,
        ];
    }
}
