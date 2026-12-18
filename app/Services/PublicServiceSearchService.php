<?php

namespace App\Services;

use App\Models\PublicOffice;
use Illuminate\Support\Collection;

/**
 * Resolves natural-language Indonesian citizen queries (e.g. "buat KTP di Purwokerto",
 * "KTP hilang", "perpanjang SIM", "buat SKCK", "buat NIB UMKM") into:
 * - Detected city/regency
 * - Structured service intent & optional 1-click clarification chips
 * - Strictly validated matching public offices (only offices supporting the service!)
 * - Step-by-step verified civic procedure with official legal bases & checklists
 */
class PublicServiceSearchService
{
    /**
     * City aliases mapped to canonical `public_offices.city` values.
     *
     * @var array<string, string>
     */
    private const CITY_ALIASES = [
        'purwokerto' => 'Purwokerto',
        'banyumas' => 'Purwokerto',
        'semarang' => 'Semarang',
        'banda aceh' => 'Banda Aceh',
        'sabang' => 'Banda Aceh',
        'aceh' => 'Banda Aceh',
        'medan' => 'Medan',
        'palembang' => 'Palembang',
        'jakarta' => 'Jakarta',
        'bandung' => 'Bandung',
        'surakarta' => 'Solo',
        'solo' => 'Solo',
        'yogyakarta' => 'Yogyakarta',
        'jogja' => 'Yogyakarta',
        'yogya' => 'Yogyakarta',
        'surabaya' => 'Surabaya',
        'denpasar' => 'Denpasar',
        'bali' => 'Denpasar',
        'pontianak' => 'Pontianak',
        'balikpapan' => 'Balikpapan',
        'makassar' => 'Makassar',
        'manado' => 'Manado',
        'miangas' => 'Manado',
        'kupang' => 'Kupang',
        'rote' => 'Kupang',
        'pulau rote' => 'Kupang',
        'ambon' => 'Ambon',
        'jayapura' => 'Jayapura',
        'merauke' => 'Merauke',
    ];

    public function detectCityFromQuery(string $query): ?string
    {
        $normalized = mb_strtolower(trim($query));
        if ($normalized === '') {
            return null;
        }

        foreach (self::CITY_ALIASES as $alias => $canonical) {
            if (preg_match('/\b'.preg_quote($alias, '/').'\b/u', $normalized) === 1) {
                return $canonical;
            }
        }

        return null;
    }

    /**
     * Strip city names and filler prepositions ("di", "terdekat", "kota", "kabupaten")
     * to isolate the core civic service intent.
     */
    public function stripLocationTerms(string $query): string
    {
        $clean = mb_strtolower(trim($query));
        foreach (array_keys(self::CITY_ALIASES) as $alias) {
            $clean = preg_replace('/\b(?:di\s+)?(?:kota\s+|kabupaten\s+|kab\.?\s+)?'.preg_quote($alias, '/').'\b/u', ' ', $clean) ?? $clean;
        }
        $clean = preg_replace('/\b(terdekat|dekat sini|sekitar saya|di sekitar)\b/u', ' ', $clean) ?? $clean;

        return trim((string) preg_replace('/\s+/', ' ', $clean));
    }

    /**
     * Detect primary service intent & sub-intent from query or explicit `service` filter.
     *
     * @return array{
     *   key: string,
     *   sub_key: string,
     *   label: string,
     *   required_office_types: array<int, string>,
     *   required_service_tags: array<int, string>,
     *   needs_clarification: bool,
     *   clarification_prompt: ?string,
     *   clarifications: array<int, array{key: string, label: string, query: string}>
     * }|null
     */
    public function detectIntent(string $query, string $explicitService = ''): ?array
    {
        $serviceParam = mb_strtolower(trim($explicitService));
        $q = $this->stripLocationTerms($query);
        $combined = trim($serviceParam !== '' ? $serviceParam.' '.$q : $q);

        if ($combined === '') {
            return null;
        }

        // 1. Dompet hilang (multi-document chain)
        if (str_contains($combined, 'dompet') || str_contains($combined, 'kecopetan')) {
            return [
                'key' => 'dompet-hilang',
                'sub_key' => 'dompet-hilang',
                'label' => 'Dompet & Dokumen Hilang',
                'required_office_types' => ['polsek', 'dukcapil', 'mpp', 'satpas'],
                'required_service_tags' => ['surat-kehilangan', 'ktp', 'sim-cetak', 'buat-sim'],
                'needs_clarification' => false,
                'clarification_prompt' => null,
                'clarifications' => [],
            ];
        }

        // 2. KTP / e-KTP (supports 5 clear sub-intents + 1-click clarification)
        if (
            str_contains($combined, 'ktp')
            || str_contains($combined, 'ektp')
            || str_contains($combined, 'e-ktp')
            || str_contains($combined, 'perekaman')
            || str_contains($combined, 'dukcapil')
        ) {
            $subKey = 'ktp-baru';
            $needsClarification = false;

            if (str_contains($combined, 'hilang')) {
                $subKey = 'ktp-hilang';
            } elseif (str_contains($combined, 'rusak') || str_contains($combined, 'patah') || str_contains($combined, 'kelupas')) {
                $subKey = 'ktp-rusak';
            } elseif (str_contains($combined, 'ubah') || str_contains($combined, 'perubahan') || str_contains($combined, 'ganti nama') || str_contains($combined, 'status')) {
                $subKey = 'ktp-ubah-data';
            } elseif (str_contains($combined, 'pindah') || str_contains($combined, 'domisili')) {
                $subKey = 'ktp-pindah';
            } elseif (str_contains($combined, 'baru') || str_contains($combined, 'pertama') || str_contains($combined, 'rekam')) {
                $subKey = 'ktp-baru';
                // Still show quick switcher if user only said "buat KTP" without clarifying baru/hilang/rusak
                $needsClarification = ! str_contains($combined, 'rekam') && ! str_contains($combined, 'pertama');
            } else {
                $needsClarification = true;
            }

            $officeTypes = $subKey === 'ktp-hilang'
                ? ['polsek', 'dukcapil', 'mpp']
                : ['dukcapil', 'mpp'];

            $serviceTags = $subKey === 'ktp-hilang'
                ? ['surat-kehilangan', 'ktp']
                : ['ktp'];

            return [
                'key' => 'ktp',
                'sub_key' => $subKey,
                'label' => match ($subKey) {
                    'ktp-hilang' => 'Penggantian KTP-el Hilang',
                    'ktp-rusak' => 'Penggantian KTP-el Rusak',
                    'ktp-ubah-data' => 'Perubahan Data KTP-el',
                    'ktp-pindah' => 'Pindah Datang & Cetak KTP-el',
                    default => 'Pembuatan KTP-el Baru (Perekaman)',
                },
                'required_office_types' => $officeTypes,
                'required_service_tags' => $serviceTags,
                'needs_clarification' => $needsClarification,
                'clarification_prompt' => 'Pilih jenis keperluan KTP Anda agar syarat dan instansi tujuan tepat:',
                'clarifications' => [
                    ['key' => 'ktp-baru', 'label' => 'KTP Baru (Perekaman)', 'query' => 'buat KTP baru'],
                    ['key' => 'ktp-hilang', 'label' => 'KTP Hilang', 'query' => 'KTP hilang'],
                    ['key' => 'ktp-rusak', 'label' => 'KTP Rusak', 'query' => 'KTP rusak'],
                    ['key' => 'ktp-ubah-data', 'label' => 'Perubahan Data', 'query' => 'perubahan data KTP'],
                    ['key' => 'ktp-pindah', 'label' => 'Pindah Datang', 'query' => 'pindah datang KTP'],
                ],
            ];
        }

        // 3. SIM (baru vs perpanjang)
        if (str_contains($combined, 'sim')) {
            $isRenew = str_contains($combined, 'perpanjang') && ! str_contains($combined, 'mati') && ! str_contains($combined, 'hilang');
            $subKey = $isRenew ? 'sim-perpanjang' : 'sim-baru';
            $needsClarification = ! str_contains($combined, 'perpanjang') && ! str_contains($combined, 'baru');

            return [
                'key' => 'sim',
                'sub_key' => $subKey,
                'label' => $isRenew ? 'Perpanjangan SIM' : 'Pembuatan SIM Baru',
                'required_office_types' => $isRenew ? ['klinik_sim', 'mpp', 'satpas'] : ['klinik_sim', 'satpas', 'mpp'],
                'required_service_tags' => $isRenew ? ['sim-kesehatan', 'perpanjang-sim', 'sim-cetak'] : ['sim-kesehatan', 'sim-ujian', 'sim-cetak', 'buat-sim'],
                'needs_clarification' => $needsClarification,
                'clarification_prompt' => 'Apakah Anda ingin membuat SIM baru atau memperpanjang SIM yang masih aktif?',
                'clarifications' => [
                    ['key' => 'sim-baru', 'label' => 'Buat SIM Baru', 'query' => 'ingin buat SIM baru'],
                    ['key' => 'sim-perpanjang', 'label' => 'Perpanjang SIM', 'query' => 'perpanjang SIM'],
                ],
            ];
        }

        // 4. Paspor
        if (str_contains($combined, 'paspor') || str_contains($combined, 'imigrasi')) {
            return [
                'key' => 'paspor',
                'sub_key' => 'paspor',
                'label' => 'Pembuatan / Penggantian Paspor',
                'required_office_types' => ['imigrasi', 'mpp'],
                'required_service_tags' => ['paspor'],
                'needs_clarification' => false,
                'clarification_prompt' => null,
                'clarifications' => [],
            ];
        }

        // 5. SKCK
        if (str_contains($combined, 'skck')) {
            return [
                'key' => 'skck',
                'sub_key' => 'skck',
                'label' => 'Pembuatan SKCK',
                'required_office_types' => ['polsek'],
                'required_service_tags' => ['skck'],
                'needs_clarification' => false,
                'clarification_prompt' => null,
                'clarifications' => [],
            ];
        }

        // 6. NIB UMKM / OSS
        if (str_contains($combined, 'nib') || str_contains($combined, 'umkm') || str_contains($combined, 'oss')) {
            return [
                'key' => 'nib',
                'sub_key' => 'nib',
                'label' => 'Pendaftaran NIB UMKM (OSS)',
                'required_office_types' => ['mpp'],
                'required_service_tags' => ['nib-oss'],
                'needs_clarification' => false,
                'clarification_prompt' => null,
                'clarifications' => [],
            ];
        }

        return null;
    }

    /**
     * Check whether an office genuinely supports the detected intent.
     *
     * @param  array<string, mixed>  $intent
     */
    public function officeSupportsIntent(PublicOffice $office, array $intent): bool
    {
        $officeServices = array_map('mb_strtolower', (array) ($office->services ?? []));
        $requiredTags = $intent['required_service_tags'] ?? [];

        foreach ($requiredTags as $tag) {
            if (in_array(mb_strtolower($tag), $officeServices, true)) {
                return true;
            }
        }

        // Strict check for KTP / Paspor / SKCK / NIB: never match unrelated offices
        if (in_array($intent['key'], ['ktp', 'paspor', 'skck', 'nib'], true)) {
            return false;
        }

        return in_array($office->type, $intent['required_office_types'] ?? [], true);
    }

    /**
     * Build a complete step-by-step civic journey & preparation checklist matched
     * to real offices in the selected city.
     *
     * @param  array<string, mixed>|null  $intent
     * @param  Collection<int, array{model: PublicOffice, distance_km: float}>  $sortedOffices
     * @return array<string, mixed>|null
     */
    public function buildJourney(?array $intent, Collection $sortedOffices, string $city, string $distanceBasis = 'city_center'): ?array
    {
        if ($intent === null) {
            return null;
        }

        $findNearest = function (array $types, ?string $serviceTag = null) use ($sortedOffices): ?array {
            foreach ($sortedOffices as $item) {
                /** @var PublicOffice $office */
                $office = $item['model'];
                if (in_array($office->type, $types, true)) {
                    if ($serviceTag === null || in_array($serviceTag, $office->services ?? [], true)) {
                        return $item;
                    }
                }
            }

            return null;
        };

        $subKey = $intent['sub_key'];
        $verifiedDate = '17 Des 2026';

        // === KTP FLOWS (Baru, Hilang, Rusak, Perubahan Data, Pindah Datang) ===
        if ($intent['key'] === 'ktp') {
            $dukcapil = $findNearest(['dukcapil'], 'ktp') ?? $findNearest(['mpp'], 'ktp');
            $polsek = $findNearest(['polsek'], 'surat-kehilangan') ?? $findNearest(['polsek']);
            $cityLabel = $city !== '' && $city !== 'Semua' ? $city : 'wilayah Anda';

            $steps = [];

            if ($subKey === 'ktp-hilang') {
                $steps[] = [
                    'step' => 1,
                    'id' => 'ktp-hilang-1',
                    'title' => 'Buat Surat Keterangan Kehilangan (STPLK)',
                    'desc' => 'Datang ke SPKT Polsek/Polresta terdekat dan sampaikan kronologi kehilangan e-KTP untuk mendapatkan STPLK resmi.',
                    'documents' => ['Fotokopi Kartu Keluarga (KK) atau foto KK di HP', 'Mengetahui NIK / alamat sesuai KK'],
                    'fee' => 'Tidak dipungut biaya (Rp 0)',
                    'source_name' => 'Perpol & Standar Pelayanan SPKT Polri',
                    'source_url' => 'https://polri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => $polsek ? $polsek['model']->toMapPayload($polsek['distance_km'], $distanceBasis) : null,
                ];
                $steps[] = [
                    'step' => 2,
                    'id' => 'ktp-hilang-2',
                    'title' => 'Ajukan Cetak Ulang e-KTP di Disdukcapil / MPP',
                    'desc' => 'Serahkan STPLK asli dan fotokopi KK di loket Adminduk. Pastikan ketersediaan blanko KTP-el melalui info loket atau kanal resmi daerah.',
                    'documents' => ['Surat Keterangan Kehilangan (STPLK) asli dari kepolisian', 'Fotokopi Kartu Keluarga (KK) terbaru'],
                    'fee' => 'Tidak dipungut biaya (Rp 0 - UU No. 24/2013 Pasal 79A)',
                    'source_name' => 'UU No. 24 Tahun 2013 & Perpres 96/2018',
                    'source_url' => $dukcapil ? $dukcapil['model']->defaultSourceUri() : 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => $dukcapil ? $dukcapil['model']->toMapPayload($dukcapil['distance_km'], $distanceBasis) : null,
                ];
            } elseif ($subKey === 'ktp-rusak') {
                $steps[] = [
                    'step' => 1,
                    'id' => 'ktp-rusak-1',
                    'title' => 'Siapkan Fisik KTP-el Rusak & Fotokopi KK',
                    'desc' => 'Untuk KTP-el rusak (patah, terkelupas, atau foto pudar), tidak diperlukan surat kehilangan polisi.',
                    'documents' => ['Fisik KTP-el yang rusak', 'Fotokopi Kartu Keluarga (KK) terbaru'],
                    'fee' => 'Tidak dipungut biaya (Rp 0)',
                    'source_name' => 'Perpres No. 96 Tahun 2018',
                    'source_url' => 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => null,
                ];
                $steps[] = [
                    'step' => 2,
                    'id' => 'ktp-rusak-2',
                    'title' => 'Datang ke Disdukcapil / Loket Adminduk MPP',
                    'desc' => 'Serahkan fisik KTP rusak dan fotokopi KK untuk pencetakan ulang. Aktifkan juga IKD (Identitas Kependudukan Digital) sebagai cadangan resmi.',
                    'documents' => ['KTP-el rusak asli', 'Fotokopi KK'],
                    'fee' => 'Tidak dipungut biaya (Rp 0 - UU No. 24/2013 Pasal 79A)',
                    'source_name' => 'Disdukcapil & Kemendagri',
                    'source_url' => $dukcapil ? $dukcapil['model']->defaultSourceUri() : 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => $dukcapil ? $dukcapil['model']->toMapPayload($dukcapil['distance_km'], $distanceBasis) : null,
                ];
            } elseif ($subKey === 'ktp-ubah-data') {
                $steps[] = [
                    'step' => 1,
                    'id' => 'ktp-ubah-1',
                    'title' => 'Siapkan Dokumen Pendukung Perubahan Elemen Data',
                    'desc' => 'Bawa dokumen dasar perubahan seperti buku nikah/akta cerai, ijazah terakhir, atau surat keterangan perubahan pekerjaan/alamat.',
                    'documents' => ['KTP-el asli', 'Kartu Keluarga (KK) asli', 'Dokumen pendukung perubahan (Buku Nikah/Ijazah/SK)'],
                    'fee' => 'Tidak dipungut biaya (Rp 0)',
                    'source_name' => 'Perpres No. 96 Tahun 2018',
                    'source_url' => 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => true,
                    'office' => null,
                ];
                $steps[] = [
                    'step' => 2,
                    'id' => 'ktp-ubah-2',
                    'title' => 'Ajukan Pembaruan KK & Cetak Ulang KTP-el',
                    'desc' => 'Petugas Disdukcapil akan memperbarui elemen data di KK terlebih dahulu lalu mencetak KTP-el baru.',
                    'documents' => ['Formulir F-1.06 (disediakan di loket/kanal resmi daerah)', 'Berkas pendukung asli & fotokopi'],
                    'fee' => 'Tidak dipungut biaya (Rp 0 - UU No. 24/2013 Pasal 79A)',
                    'source_name' => 'Disdukcapil Setempat',
                    'source_url' => $dukcapil ? $dukcapil['model']->defaultSourceUri() : 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => true,
                    'office' => $dukcapil ? $dukcapil['model']->toMapPayload($dukcapil['distance_km'], $distanceBasis) : null,
                ];
            } elseif ($subKey === 'ktp-pindah') {
                $steps[] = [
                    'step' => 1,
                    'id' => 'ktp-pindah-1',
                    'title' => 'Urus SKPWNI dari Disdukcapil Daerah Asal',
                    'desc' => 'Pastikan Surat Keterangan Pindah WNI (SKPWNI) sudah diterbitkan oleh Disdukcapil kabupaten/kota asal (kini tidak memerlukan pengantar RT/RW sesuai Perpres 96/2018).',
                    'documents' => ['SKPWNI dari daerah asal', 'KTP-el & KK lama'],
                    'fee' => 'Tidak dipungut biaya (Rp 0)',
                    'source_name' => 'Perpres No. 96 Tahun 2018',
                    'source_url' => 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => null,
                ];
                $steps[] = [
                    'step' => 2,
                    'id' => 'ktp-pindah-2',
                    'title' => 'Lapor Kedatangan & Cetak KTP-el Alamat Baru',
                    'desc' => 'Serahkan SKPWNI ke Disdukcapil/MPP tujuan untuk penerbitan KK dan KTP-el sesuai alamat domisili baru.',
                    'documents' => ['SKPWNI asli', 'KTP-el lama (akan ditarik saat cetak baru)'],
                    'fee' => 'Tidak dipungut biaya (Rp 0 - UU No. 24/2013 Pasal 79A)',
                    'source_name' => 'Disdukcapil Tujuan',
                    'source_url' => $dukcapil ? $dukcapil['model']->defaultSourceUri() : 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => true,
                    'office' => $dukcapil ? $dukcapil['model']->toMapPayload($dukcapil['distance_km'], $distanceBasis) : null,
                ];
            } else {
                // ktp-baru (perekaman pertama kali)
                $steps[] = [
                    'step' => 1,
                    'id' => 'ktp-baru-1',
                    'title' => 'Siapkan Berkas Syarat Perekaman KTP-el Baru',
                    'desc' => 'Berlaku untuk WNI berusia minimal 17 tahun atau sudah/pernah menikah. Tidak perlu surat pengantar RT/RW (Perpres 96/2018).',
                    'documents' => ['Fotokopi Kartu Keluarga (KK) terbaru yang memuat NIK Anda', 'Akta Kelahiran / Ijazah (opsional untuk verifikasi ejaan nama)'],
                    'fee' => 'Tidak dipungut biaya (Rp 0)',
                    'source_name' => 'Perpres No. 96 Tahun 2018',
                    'source_url' => 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => null,
                ];
                $steps[] = [
                    'step' => 2,
                    'id' => 'ktp-baru-2',
                    'title' => 'Perekaman Biometrik di Disdukcapil / MPP / Kecamatan',
                    'desc' => 'Datang ke loket perekaman untuk pengambilan pasfoto langsung, sidik jari, tanda tangan digital, dan pemindaian iris mata.',
                    'documents' => ['Fotokopi KK', 'Berpakaian rapi (kerah disarankan) untuk foto KTP-el'],
                    'fee' => 'Tidak dipungut biaya (Rp 0 - UU No. 24/2013 Pasal 79A)',
                    'source_name' => 'Disdukcapil & Kemendagri',
                    'source_url' => $dukcapil ? $dukcapil['model']->defaultSourceUri() : 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => $dukcapil ? $dukcapil['model']->toMapPayload($dukcapil['distance_km'], $distanceBasis) : null,
                ];
                $steps[] = [
                    'step' => 3,
                    'id' => 'ktp-baru-3',
                    'title' => 'Ambil KTP-el & Aktivasi IKD (Opsional)',
                    'desc' => 'Tunggu verifikasi data tunggal (PRR). Setelah status siap cetak, ambil fisik KTP-el di loket atau aktifkan Identitas Kependudukan Digital (IKD) dengan bantuan petugas.',
                    'documents' => ['Bukti tanda terima perekaman', 'Ponsel Android/iOS jika ingin mengaktifkan IKD'],
                    'fee' => 'Tidak dipungut biaya (Rp 0)',
                    'source_name' => 'Kemendagri Dirjen Dukcapil',
                    'source_url' => $dukcapil ? $dukcapil['model']->defaultSourceUri() : 'https://dukcapil.kemendagri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => true,
                    'office' => $dukcapil ? $dukcapil['model']->toMapPayload($dukcapil['distance_km'], $distanceBasis) : null,
                ];
            }

            return [
                'intent_key' => $intent['key'],
                'sub_key' => $subKey,
                'title' => $intent['label'].' di '.$cityLabel,
                'summary' => 'Ikuti tahapan berikut sebelum berangkat agar berkas langsung diterima di loket Adminduk tanpa bolak-balik.',
                'eligible' => 'WNI berusia minimal 17 tahun atau sudah/pernah menikah dan terdaftar dalam Kartu Keluarga.',
                'official_fee_summary' => 'Tidak dipungut biaya (Rp 0) berdasarkan UU No. 24 Tahun 2013 Pasal 79A.',
                'estimated_process' => '15–45 menit di loket (tergantung antrean & ketersediaan blanko; konfirmasi jam layanan setempat).',
                'important_note' => 'Siapkan dokumen asli untuk ditunjukkan bila diminta petugas. Beberapa daerah mewajibkan pendaftaran antrean online terlebih dahulu melalui portal/WhatsApp resmi Disdukcapil.',
                'diagnose_url' => route('diagnose', ['q' => $subKey === 'ktp-hilang' ? 'KTP hilang' : 'Buat KTP baru']),
                'steps' => $steps,
            ];
        }

        // === SIM FLOWS (Baru & Perpanjang) ===
        if ($intent['key'] === 'sim') {
            $step1 = $findNearest(['klinik_sim']);
            $step2 = $findNearest(['satpas'], 'sim-ujian') ?? $findNearest(['satpas']);
            $step3 = $findNearest(['mpp'], 'sim-cetak') ?? $findNearest(['satpas'], 'sim-cetak') ?? $step2;
            $isRenew = $subKey === 'sim-perpanjang';

            $steps = [];
            if ($step1) {
                $steps[] = [
                    'step' => 1,
                    'id' => 'sim-1',
                    'title' => 'Tes Kesehatan Jasmani & Psikologi SIM',
                    'desc' => 'Ambil surat keterangan sehat dokter dan hasil tes psikologi sebagai syarat wajib penerbitan/perpanjangan SIM.',
                    'documents' => ['e-KTP asli & fotokopi', $isRenew ? 'SIM lama yang masih berlaku' : 'Kartu JKN/BPJS Kesehatan aktif (sesuai ketentuan Korlantas)'],
                    'fee' => 'Sesuai tarif resmi klinik / e-PPsi (konfirmasi tarif setempat)',
                    'source_name' => 'Perpol No. 5 Tahun 2021 tentang Penerbitan & Penandaan SIM',
                    'source_url' => 'https://korlantas.polri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => true,
                    'office' => $step1['model']->toMapPayload($step1['distance_km'], $distanceBasis),
                ];
            }
            if ($isRenew && $step3) {
                $steps[] = [
                    'step' => count($steps) + 1,
                    'id' => 'sim-renew-2',
                    'title' => 'Perpanjangan di Loket MPP / Satpas / Aplikasi SINAR',
                    'desc' => 'Serahkan SIM lama yang masih berlaku, fotokopi KTP, serta hasil tes kesehatan & psikologi. Jika masa berlaku terlewat 1 hari pun, wajib prosedur SIM Baru.',
                    'documents' => ['SIM asli yang masih berlaku', 'e-KTP asli', 'Hasil tes kesehatan & psikologi'],
                    'fee' => 'PNBP Perpanjang: SIM C Rp 75.000 / SIM A Rp 80.000 (PP No. 76/2020)',
                    'source_name' => 'PP No. 76 Tahun 2020 tentang Jenis & Tarif PNBP Polri',
                    'source_url' => 'https://korlantas.polri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => $step3['model']->toMapPayload($step3['distance_km'], $distanceBasis),
                ];
            } else {
                if ($step2) {
                    $steps[] = [
                        'step' => count($steps) + 1,
                        'id' => 'sim-2',
                        'title' => 'Ujian Teori & Praktik di Satpas',
                        'desc' => 'Registrasi berkas, pembayaran PNBP resmi melalui loket bank, ujian teori komputer, dan ujian praktik lapangan sirkuit.',
                        'documents' => ['e-KTP asli & fotokopi', 'Hasil tes kesehatan & psikologi', 'Bukti pembayaran PNBP bank'],
                        'fee' => 'PNBP SIM Baru: SIM C Rp 100.000 / SIM A Rp 120.000 (PP No. 76/2020)',
                        'source_name' => 'PP No. 76 Tahun 2020',
                        'source_url' => 'https://korlantas.polri.go.id/',
                        'verified_at' => $verifiedDate,
                        'needs_confirmation' => false,
                        'office' => $step2['model']->toMapPayload($step2['distance_km'], $distanceBasis),
                    ];
                }
                if ($step3) {
                    $steps[] = [
                        'step' => count($steps) + 1,
                        'id' => 'sim-3',
                        'title' => 'Foto Biometrik & Cetak Kartu SIM',
                        'desc' => 'Setelah lulus ujian praktik, lakukan foto sidik jari & pencetakan fisik kartu SIM di loket cetak resmi.',
                        'documents' => ['Bukti lulus ujian teori & praktik Satpas'],
                        'fee' => 'Sudah termasuk PNBP (Rp 0 biaya tambahan)',
                        'source_name' => 'Korlantas Polri',
                        'source_url' => 'https://korlantas.polri.go.id/',
                        'verified_at' => $verifiedDate,
                        'needs_confirmation' => false,
                        'office' => $step3['model']->toMapPayload($step3['distance_km'], $distanceBasis),
                    ];
                }
            }

            if ($steps !== []) {
                return [
                    'intent_key' => 'sim',
                    'sub_key' => $subKey,
                    'title' => $isRenew ? 'Alur Perpanjangan SIM Terdekat' : 'Alur Lokasi Pembuatan SIM Terdekat',
                    'summary' => $isRenew
                        ? 'Pastikan SIM masih aktif sebelum jatuh tempo. Siapkan tes kesehatan & psikologi lalu datang ke MPP/Satpas atau gunakan aplikasi Digital Korlantas (SINAR).'
                        : 'Ikuti tahapan berurutan dari tes kesehatan & psikologi, ujian teori/praktik di Satpas, hingga cetak kartu SIM.',
                    'eligible' => 'WNI usia minimal 17 tahun (SIM A/C), sehat jasmani & rohani, memiliki e-KTP.',
                    'official_fee_summary' => $isRenew
                        ? 'PNBP Perpanjang SIM C Rp 75.000 / SIM A Rp 80.000 (belum termasuk tes kesehatan & psikologi).'
                        : 'PNBP SIM Baru: SIM C Rp 100.000 / SIM A Rp 120.000 (PP No. 76/2020).',
                    'estimated_process' => $isRenew ? '30–60 menit di loket' : '2–4 jam tergantung antrean ujian',
                    'important_note' => 'Bayar PNBP hanya di loket bank/BRI resmi di dalam Satpas; tolak tawaran calo di luar gedung.',
                    'diagnose_url' => route('diagnose', ['q' => $isRenew ? 'Perpanjang SIM' : 'Buat SIM C baru']),
                    'steps' => $steps,
                ];
            }
        }

        // === DOMPET HILANG ===
        if ($intent['key'] === 'dompet-hilang') {
            $step1 = $findNearest(['polsek']);
            $step2 = $findNearest(['dukcapil', 'mpp'], 'ktp') ?? $findNearest(['dukcapil', 'mpp']);
            $step3 = $findNearest(['satpas']);

            $steps = [];
            if ($step1) {
                $steps[] = [
                    'step' => 1,
                    'id' => 'dompet-1',
                    'title' => 'Buat Surat Kehilangan (STPLK)',
                    'desc' => 'Lapor ke SPKT Polsek/Polresta terdekat untuk mendapatkan surat keterangan kehilangan resmi sebagai dasar cetak ulang dokumen lain.',
                    'documents' => ['Foto/fotokopi KK atau catatan NIK', 'Daftar dokumen yang hilang'],
                    'fee' => 'Tidak dipungut biaya (Rp 0)',
                    'source_name' => 'Standar Layanan SPKT Polri',
                    'source_url' => 'https://polri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => $step1['model']->toMapPayload($step1['distance_km'], $distanceBasis),
                ];
            }
            if ($step2) {
                $steps[] = [
                    'step' => 2,
                    'id' => 'dompet-2',
                    'title' => 'Cetak Ulang e-KTP di Disdukcapil / MPP',
                    'desc' => 'Bawa STPLK & KK ke Disdukcapil atau Mal Pelayanan Publik untuk cetak ulang e-KTP sebelum mengurus SIM/bank.',
                    'documents' => ['STPLK asli', 'Fotokopi Kartu Keluarga (KK)'],
                    'fee' => 'Tidak dipungut biaya (Rp 0 - UU Adminduk)',
                    'source_name' => 'UU No. 24 Tahun 2013 Pasal 79A',
                    'source_url' => $step2['model']->defaultSourceUri(),
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => false,
                    'office' => $step2['model']->toMapPayload($step2['distance_km'], $distanceBasis),
                ];
            }
            if ($step3) {
                $steps[] = [
                    'step' => 3,
                    'id' => 'dompet-3',
                    'title' => 'Urus Penggantian SIM / STNK',
                    'desc' => 'Setelah e-KTP selesai, lanjut ke Satpas/Samsat untuk penggantian SIM atau STNK yang hilang.',
                    'documents' => ['e-KTP baru', 'STPLK asli', 'Fotokopi SIM/STNK lama jika ada'],
                    'fee' => 'Sesuai tarif PNBP resmi (PP No. 76/2020)',
                    'source_name' => 'PP No. 76 Tahun 2020',
                    'source_url' => 'https://korlantas.polri.go.id/',
                    'verified_at' => $verifiedDate,
                    'needs_confirmation' => true,
                    'office' => $step3['model']->toMapPayload($step3['distance_km'], $distanceBasis),
                ];
            }

            if ($steps !== []) {
                return [
                    'intent_key' => 'dompet-hilang',
                    'sub_key' => 'dompet-hilang',
                    'title' => 'Alur Lokasi Urus Dompet & e-KTP Hilang',
                    'summary' => 'Mulai dari Polsek (STPLK), lalu Disdukcapil/MPP (e-KTP), baru ke Satpas/Bank agar berkas langsung diterima.',
                    'eligible' => 'Pemilik dokumen yang mengalami kehilangan.',
                    'official_fee_summary' => 'STPLK Rp 0, Cetak ulang e-KTP Rp 0; penggantian SIM/STNK mengikuti PNBP resmi.',
                    'estimated_process' => '1 hari kerja untuk STPLK & e-KTP',
                    'important_note' => 'Segera blokir kartu ATM/bank via call center resmi sebelum mengurus surat kehilangan.',
                    'diagnose_url' => route('diagnose', ['q' => 'Dompet hilang isinya KTP, SIM C, dan STNK']),
                    'steps' => $steps,
                ];
            }
        }

        // === PASPOR ===
        if ($intent['key'] === 'paspor') {
            $step1 = $findNearest(['imigrasi', 'mpp'], 'paspor') ?? $findNearest(['imigrasi']);
            if ($step1) {
                return [
                    'intent_key' => 'paspor',
                    'sub_key' => 'paspor',
                    'title' => 'Alur Pengurusan Paspor Terdekat',
                    'summary' => 'Daftar antrean terlebih dahulu lewat aplikasi resmi M-Paspor lalu hadir sesuai jadwal untuk wawancara & foto biometrik.',
                    'eligible' => 'WNI dengan dokumen identitas (e-KTP, KK, dan Akta Lahir/Ijazah/Buku Nikah) yang datanya sinkron.',
                    'official_fee_summary' => 'Sesuai PP PNBP Keimigrasian (dibayar via kode billing M-Paspor, tanpa uang tunai di loket).',
                    'estimated_process' => 'Wawancara ±30 menit; penerbitan paspor ±4 hari kerja setelah pembayaran',
                    'important_note' => 'Pastikan ejaan nama dan tanggal lahir pada KTP, KK, dan Akta/Ijazah sama persis sebelum mendaftar M-Paspor.',
                    'diagnose_url' => route('diagnose', ['q' => 'Bikin Paspor baru']),
                    'steps' => [[
                        'step' => 1,
                        'id' => 'paspor-1',
                        'title' => 'Wawancara, Foto Biometrik & Pengambilan Paspor',
                        'desc' => 'Bawa dokumen asli dan kode pendaftaran M-Paspor sesuai jadwal yang telah dipilih.',
                        'documents' => ['e-KTP asli', 'Kartu Keluarga (KK) asli', 'Akta Kelahiran / Ijazah / Buku Nikah asli', 'Bukti antrean & kode billing M-Paspor'],
                        'fee' => 'Sesuai tarif resmi M-Paspor (PP No. 45/2024 - konfirmasi di aplikasi M-Paspor)',
                        'source_name' => 'Direktorat Jenderal Imigrasi RI',
                        'source_url' => 'https://www.imigrasi.go.id/',
                        'verified_at' => $verifiedDate,
                        'needs_confirmation' => true,
                        'office' => $step1['model']->toMapPayload($step1['distance_km'], $distanceBasis),
                    ]],
                ];
            }
        }

        // === SKCK ===
        if ($intent['key'] === 'skck') {
            $step1 = $findNearest(['polsek'], 'skck') ?? $findNearest(['polsek']);
            if ($step1) {
                return [
                    'intent_key' => 'skck',
                    'sub_key' => 'skck',
                    'title' => 'Alur Pembuatan SKCK Terdekat',
                    'summary' => 'Daftar online lewat SuperApp Polri Presisi atau langsung ke loket SKCK Polsek/Polres membawa berkas syarat.',
                    'eligible' => 'WNI untuk keperluan melamar kerja, CPNS/BUMN, beasiswa, atau administrasi resmi.',
                    'official_fee_summary' => 'PNBP resmi Rp 30.000 (PP No. 76 Tahun 2020).',
                    'estimated_process' => '15–45 menit di loket',
                    'important_note' => 'Untuk keperluan melamar CPNS/luar negeri tertentu, pastikan tingkat penerbitan (Polsek, Polres, Polda, atau Mabes) sesuai syarat instansi tujuan.',
                    'diagnose_url' => route('diagnose', ['q' => 'Buat SKCK']),
                    'steps' => [[
                        'step' => 1,
                        'id' => 'skck-1',
                        'title' => 'Loket Pelayanan SKCK Kepolisian',
                        'desc' => 'Serahkan berkas atau tunjukkan barcode registrasi SuperApp Polri Presisi di loket SKCK.',
                        'documents' => ['Fotokopi e-KTP & KK', 'Fotokopi Akta Kelahiran / Ijazah', 'Pasfoto 4×6 latar merah (4–6 lembar)', 'Kepesertaan JKN/BPJS aktif'],
                        'fee' => 'Rp 30.000 (PNBP Resmi - PP No. 76/2020)',
                        'source_name' => 'Polri & PP No. 76 Tahun 2020',
                        'source_url' => 'https://polri.go.id/',
                        'verified_at' => $verifiedDate,
                        'needs_confirmation' => false,
                        'office' => $step1['model']->toMapPayload($step1['distance_km'], $distanceBasis),
                    ]],
                ];
            }
        }

        // === NIB UMKM (OSS) ===
        if ($intent['key'] === 'nib') {
            $step1 = $findNearest(['mpp'], 'nib-oss') ?? $findNearest(['mpp']);
            if ($step1) {
                return [
                    'intent_key' => 'nib',
                    'sub_key' => 'nib',
                    'title' => 'Pendampingan NIB UMKM (OSS) Terdekat',
                    'summary' => 'Selain daftar mandiri di oss.go.id, pelaku usaha mikro/kecil bisa dibantu gratis di loket DPMPTSP Mal Pelayanan Publik.',
                    'eligible' => 'Pelaku usaha perorangan / UMKM dengan NIK (e-KTP) dan email/nomor HP aktif.',
                    'official_fee_summary' => 'Tidak dipungut biaya (Rp 0 - PP No. 5 Tahun 2021).',
                    'estimated_process' => '15–30 menit (NIB terbit langsung berupa PDF)',
                    'important_note' => 'Siapkan perkiraan kode KBLI bidang usaha dan luas/lokasi tempat usaha agar proses di OSS lebih cepat.',
                    'diagnose_url' => route('diagnose', ['q' => 'Daftar NIB UMKM gratis lewat OSS']),
                    'steps' => [[
                        'step' => 1,
                        'id' => 'nib-1',
                        'title' => 'Loket Pendampingan OSS / NIB UMKM',
                        'desc' => 'Bawa e-KTP, email aktif, dan data usaha. Penerbitan NIB gratis dan selesai di tempat.',
                        'documents' => ['e-KTP asli (NIK valid)', 'Email & nomor WhatsApp aktif', 'NPWP (jika sudah memiliki)', 'Data jenis & alamat usaha'],
                        'fee' => 'Tidak dipungut biaya (Rp 0)',
                        'source_name' => 'Kementerian Investasi / BKPM (OSS RBA)',
                        'source_url' => 'https://oss.go.id/',
                        'verified_at' => $verifiedDate,
                        'needs_confirmation' => false,
                        'office' => $step1['model']->toMapPayload($step1['distance_km'], $distanceBasis),
                    ]],
                ];
            }
        }

        return null;
    }
}
