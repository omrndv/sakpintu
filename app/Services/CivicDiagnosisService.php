<?php

namespace App\Services;

use App\Models\CivicService;
use Illuminate\Support\Collection;

class CivicDiagnosisService
{
    /**
     * Menganalisis keluhan warga berbahasa Indonesia alami menjadi
     * rantai layanan lintas-instansi terurut lengkap dengan peringatan aturan.
     */
    public function diagnose(string $query): array
    {
        $normalized = mb_strtolower(trim($query));
        $allServices = CivicService::orderBy('priority_order')->get()->keyBy('slug');

        if ($normalized === '') {
            return [
                'query' => '',
                'chain' => collect(),
                'alerts' => [],
                'total_official_fee' => 0,
                'is_multi_case' => false,
                'suggested_letter' => null,
            ];
        }

        $matchedSlugs = [];
        $alerts = [];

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
            // Jika hanya menyebut "dompet hilang" tanpa rincian, tampilkan paket standar KTP + SIM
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
                        'message' => 'SIM yang terlambat diperpanjang meski 1 hari tidak dapat diperpanjang melalui SINAR/SIM Keliling — wajib mengikuti penerbitan SIM Baru di Satpas.',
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
                    // Hindari bentrok sim-perpanjang saat sudah terdeteksi sim mati
                    if ($slug === 'sim-perpanjang' && in_array('sim-baru', $matchedSlugs, true)) {
                        continue;
                    }
                    $matchedSlugs[] = $slug;
                    break;
                }
            }
        }

        // Deteksi indikasi pungli di query
        if (
            str_contains($normalized, 'pungli') ||
            str_contains($normalized, 'calo') ||
            str_contains($normalized, 'diminta') ||
            str_contains($normalized, 'bayar mahal')
        ) {
            $alerts[] = [
                'type' => 'pungli',
                'title' => 'Terdeteksi Kekhawatiran Biaya / Pungli',
                'message' => 'Bandingkan nominal yang diminta dengan Tarif Resmi Negara di bawah, lalu gunakan Kalkulator Cek Pungli untuk membuat draft laporan resmi SP4N-LAPOR!.',
            ];
        }

        // 2. Resolusi prasyarat otomatis (Topological Chaining)
        $resolvedSlugs = array_unique($matchedSlugs);
        $addedPrerequisites = [];

        foreach ($resolvedSlugs as $slug) {
            $service = $allServices->get($slug);
            if (! $service) {
                continue;
            }
            foreach ($service->prerequisites ?? [] as $prereqSlug) {
                // Prasyarat KTP hilang untuk SIM hanya wajib jika memang KTP ikut hilang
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
                'message' => 'Sistem otomatis menambahkan ' . implode(', ', array_unique($addedPrerequisites)) . ' di urutan awal karena menjadi syarat wajib sebelum layanan berikutnya.',
            ];
        }

        /** @var Collection<int, CivicService> $chain */
        $chain = collect($resolvedSlugs)
            ->map(fn (string $slug) => $allServices->get($slug))
            ->filter()
            ->sortBy('priority_order')
            ->values();

        $suggestedLetter = $chain->pluck('default_letter_template')->filter()->first();

        return [
            'query' => $query,
            'chain' => $chain,
            'alerts' => $alerts,
            'total_official_fee' => $chain->sum('official_fee'),
            'is_multi_case' => $chain->count() > 1,
            'suggested_letter' => $suggestedLetter,
        ];
    }
}
