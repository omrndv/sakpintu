<?php

namespace App\Http\Controllers;

use App\Models\PublicOffice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DompetAjaibController extends Controller
{
    private const CITY_HOMES = [
        'Semarang' => ['lat' => -6.9904, 'lng' => 110.4229, 'label' => 'Titik Berangkat (Pusat Kota Semarang)'],
        'Jakarta' => ['lat' => -6.1944, 'lng' => 106.8229, 'label' => 'Titik Berangkat (Pusat Kota Jakarta)'],
        'Bandung' => ['lat' => -6.9147, 'lng' => 107.6098, 'label' => 'Titik Berangkat (Pusat Kota Bandung)'],
        'Surabaya' => ['lat' => -7.2654, 'lng' => 112.7485, 'label' => 'Titik Berangkat (Pusat Kota Surabaya)'],
        'Yogyakarta' => ['lat' => -7.7926, 'lng' => 110.3658, 'label' => 'Titik Berangkat (Pusat Kota Yogyakarta)'],
    ];

    public function index(Request $request): View
    {
        $city = (string) $request->query('city', 'Semarang');
        if (! isset(self::CITY_HOMES[$city])) {
            $city = 'Semarang';
        }

        $initialPlan = $this->buildPlan(['ktp', 'sim', 'stnk'], $city, 9);

        return view('pages.dompet-ajaib', [
            'cities' => array_keys(self::CITY_HOMES),
            'defaultCity' => $city,
            'initialPlan' => $initialPlan,
            'isWargaShell' => $request->routeIs('portal.warga.*'),
        ]);
    }

    public function plan(Request $request): JsonResponse
    {
        $rawCards = (string) $request->query('cards', 'ktp,sim,stnk');
        $cards = array_values(array_filter(
            array_map('trim', explode(',', mb_strtolower($rawCards))),
            fn (string $c) => in_array($c, ['ktp', 'sim', 'stnk', 'atm'], true)
        ));

        $city = (string) $request->query('city', 'Semarang');
        if (! isset(self::CITY_HOMES[$city])) {
            $city = 'Semarang';
        }

        $hour = max(7, min(17, (int) $request->query('hour', 9)));

        return response()->json($this->buildPlan($cards, $city, $hour));
    }

    private function buildPlan(array $selectedCards, string $city, int $startHour): array
    {
        $home = self::CITY_HOMES[$city];
        $allActive = PublicOffice::cachedActive();
        $offices = $allActive->where('city', $city)->values();
        if ($offices->isEmpty()) {
            $offices = $allActive->where('city', 'Semarang')->values();
        }

        $findOffice = function (callable $matcher, ?int $excludeId = null) use ($offices): ?PublicOffice {
            foreach ($offices as $office) {
                if ($excludeId !== null && $office->id === $excludeId) {
                    continue;
                }
                if ($matcher($office)) {
                    return $office;
                }
            }

            return null;
        };

        $polsek = $findOffice(fn (PublicOffice $o) => $o->type === 'polsek')
            ?? $offices->first();
        $dukcapil = $findOffice(fn (PublicOffice $o) => $o->type === 'dukcapil')
            ?? $findOffice(fn (PublicOffice $o) => $o->type === 'mpp')
            ?? $offices->first();
        $mpp = $findOffice(fn (PublicOffice $o) => $o->type === 'mpp', $dukcapil?->id)
            ?? $findOffice(fn (PublicOffice $o) => $o->type === 'mpp')
            ?? $dukcapil;
        $satpas = $findOffice(fn (PublicOffice $o) => $o->type === 'satpas' && ! str_contains(mb_strtolower($o->name), 'samsat'))
            ?? $findOffice(fn (PublicOffice $o) => $o->type === 'satpas')
            ?? $mpp;
        $samsat = $findOffice(fn (PublicOffice $o) => str_contains(mb_strtolower($o->name), 'samsat'))
            ?? $findOffice(fn (PublicOffice $o) => $o->type === 'satpas', $satpas?->id)
            ?? $satpas;

        $needsStplk = count(array_intersect($selectedCards, ['ktp', 'sim', 'stnk'])) > 0;
        $steps = [];
        $dependencies = [];

        if ($needsStplk && $polsek) {
            $altPolsek = $findOffice(fn (PublicOffice $o) => $o->type === 'polsek', $polsek->id)
                ?? $mpp
                ?? $this->syntheticOffice('SPKT Polrestabes '.$city, 'Polres (STPLK 24 Jam)', $city, $home['lat'] + 0.011, $home['lng'] - 0.008, 91, 'Loket SPKT 24 jam tanpa biaya administrasi.');

            $steps[] = [
                'id' => 'step-stplk',
                'card_key' => 'stplk',
                'card_label' => 'STPLK Polisi',
                'is_prerequisite' => true,
                'title' => 'Buat Surat Kehilangan (STPLK)',
                'subtitle' => 'Kunci pembuka semua berkas negara yang hilang',
                'fee' => 'Rp 0 (Gratis)',
                'fee_amount' => 0,
                'legal_basis' => 'Perkap No. 6 Tahun 2019 & PP 76/2020 (SPKT Gratis)',
                'duration_min' => 25,
                'open_hour' => 0,
                'close_hour' => 24,
                'break_start' => null,
                'break_end' => null,
                'requires' => [],
                'requirements' => [
                    'Fotokopi / foto KTP atau KK di HP',
                    'Kronologi singkat lokasi & waktu hilang',
                    'Surat Pernyataan Kehilangan (opsional cetak A4)',
                ],
                'radar_warning' => 'Waspadai permintaan "uang kas/administrasi" Rp 20–50 rb. STPLK resmi Rp 0.',
                'anti_pungli_script' => 'Mohon maaf Pak/Bu, setahu saya penerbitan STPLK di SPKT tidak dikenakan PNBP (Rp 0). Apakah ada kuitansi resmi negara untuk biaya tersebut?',
                'studio_url' => route('studio', ['template' => 'kehilangan']),
                'office' => $this->officePayload($polsek, $home),
                'alternative' => [
                    'reason' => 'Loket SPKT Polsek penuh / sedang gangguan? Alihkan ke SPKT Polrestabes 24 jam.',
                    'office' => is_array($altPolsek) ? $altPolsek : $this->officePayload($altPolsek, $home),
                ],
            ];
        }

        if (in_array('ktp', $selectedCards, true) && $dukcapil) {
            $dependencies[] = ['from' => 'stplk', 'to' => 'ktp', 'label' => 'Wajib bawa STPLK'];
            $altKtp = ($mpp && $mpp->id !== $dukcapil->id)
                ? $this->officePayload($mpp, $home)
                : $this->syntheticOffice('Gerai Adminduk MPP '.$city, 'Mal Pelayanan Publik', $city, $home['lat'] + 0.008, $home['lng'] + 0.012, 96, 'Stok blanko terpantau aman, antrean digital cepat.');

            $steps[] = [
                'id' => 'step-ktp',
                'card_key' => 'ktp',
                'card_label' => 'KTP-el',
                'is_prerequisite' => false,
                'title' => 'Cetak Ulang e-KTP',
                'subtitle' => 'Gratis 100% tanpa surat pengantar RT/RW',
                'fee' => 'Rp 0 (Gratis UU Adminduk)',
                'fee_amount' => 0,
                'legal_basis' => 'UU No. 24 Tahun 2013 Pasal 79A (Semua dokumen kependudukan gratis)',
                'duration_min' => 45,
                'open_hour' => 8,
                'close_hour' => 15,
                'break_start' => 12,
                'break_end' => 13,
                'requires' => ['stplk'],
                'requirements' => [
                    'Surat Kehilangan (STPLK) asli dari Polsek',
                    'Kartu Keluarga (KK) asli / fotokopi QR',
                    'Tidak perlu surat pengantar RT/RW (Perpres 96/2018)',
                ],
                'radar_warning' => 'Blanko e-KTP kadang menipis setelah jam 13.30. Jika ditolak/habis, langsung klik "Ditolak" untuk pindah ke MPP.',
                'anti_pungli_script' => 'Mohon maaf Bu/Pak, sesuai UU 24/2013 Pasal 79A cetak ulang e-KTP hilang gratis Rp 0 dan tidak memerlukan pengantar RT/RW.',
                'studio_url' => route('studio', ['template' => 'kehilangan']),
                'office' => $this->officePayload($dukcapil, $home),
                'alternative' => [
                    'reason' => 'Blanko e-KTP habis atau antrean penuh di Dukcapil? Dialihkan otomatis ke Mal Pelayanan Publik (MPP) dengan skor bersih lebih tinggi.',
                    'office' => $altKtp,
                ],
            ];
        }

        if (in_array('sim', $selectedCards, true) && $satpas) {
            $reqSim = in_array('ktp', $selectedCards, true) ? ['stplk', 'ktp'] : ['stplk'];
            $dependencies[] = [
                'from' => in_array('ktp', $selectedCards, true) ? 'ktp' : 'stplk',
                'to' => 'sim',
                'label' => in_array('ktp', $selectedCards, true) ? 'Butuh e-KTP baru & STPLK' : 'Wajib bawa STPLK',
            ];

            $altSim = ($mpp && $mpp->id !== $satpas->id)
                ? $this->officePayload($mpp, $home)
                : $this->syntheticOffice('Gerai SIM MPP '.$city, 'Gerai Pelayanan SIM Terpadu', $city, $home['lat'] - 0.009, $home['lng'] + 0.011, 95, 'Pembayaran 100% BRI Virtual Account, bebas calo.');

            $steps[] = [
                'id' => 'step-sim',
                'card_key' => 'sim',
                'card_label' => 'SIM C',
                'is_prerequisite' => false,
                'title' => 'Penggantian SIM C Hilang',
                'subtitle' => 'Tanpa ujian ulang selama masa berlaku belum habis',
                'fee' => 'Rp 75.000 (PNBP Penggantian SIM C)',
                'fee_amount' => 75000,
                'legal_basis' => 'PP No. 76 Tahun 2020 (Penggantian SIM C Hilang/Rusak Rp 75.000; Penerbitan Baru Rp 100.000)',
                'duration_min' => 55,
                'open_hour' => 8,
                'close_hour' => 14,
                'break_start' => 12,
                'break_end' => 13,
                'requires' => $reqSim,
                'requirements' => [
                    'e-KTP asli & STPLK asli dari Polsek',
                    'Surat keterangan sehat dokter & tes psikologi',
                    'Pastikan masa berlaku SIM lama belum lewat 1 hari pun',
                ],
                'radar_warning' => 'Waspadai tawaran calo di area parkir. Pastikan bayar PNBP hanya via loket Bank BRI / Virtual Account.',
                'anti_pungli_script' => 'Terima kasih Pak, saya ikut antrean resmi saja dan bayar PNBP Rp 75.000 langsung lewat loket BRI sesuai PP 76/2020.',
                'studio_url' => route('inspector'),
                'office' => $this->officePayload($satpas, $home),
                'alternative' => [
                    'reason' => 'Antrean Satpas padat atau banyak calo? Dialihkan ke Gerai SIM MPP dengan pembayaran 100% cashless.',
                    'office' => $altSim,
                ],
            ];
        }

        if (in_array('stnk', $selectedCards, true) && $samsat) {
            $reqStnk = in_array('ktp', $selectedCards, true) ? ['stplk', 'ktp'] : ['stplk'];
            $dependencies[] = [
                'from' => in_array('ktp', $selectedCards, true) ? 'ktp' : 'stplk',
                'to' => 'stnk',
                'label' => in_array('ktp', $selectedCards, true) ? 'Butuh e-KTP & Cek Fisik' : 'Wajib STPLK & BPKB',
            ];

            $altStnk = ($mpp && $mpp->id !== $samsat->id)
                ? $this->officePayload($mpp, $home)
                : $this->syntheticOffice('Samsat Induk / MPP '.$city, 'Loket STNK Terpadu', $city, $home['lat'] + 0.014, $home['lng'] + 0.006, 90, 'Loket cek fisik resmi tersedia di halaman belakang.');

            $steps[] = [
                'id' => 'step-stnk',
                'card_key' => 'stnk',
                'card_label' => 'STNK',
                'is_prerequisite' => false,
                'title' => 'Duplikat STNK Hilang',
                'subtitle' => 'Bawa kendaraan untuk cek fisik & BPKB asli',
                'fee' => 'Rp 100.000 (PNBP Motor)',
                'fee_amount' => 100000,
                'legal_basis' => 'PP No. 76 Tahun 2020 (Penerbitan STNK Roda 2 Rp 100.000 / Roda 4 Rp 200.000)',
                'duration_min' => 50,
                'open_hour' => 8,
                'close_hour' => 14,
                'break_start' => 12,
                'break_end' => 13,
                'requires' => $reqStnk,
                'requirements' => [
                    'Kendaraan bermotor (untuk gesek cek fisik)',
                    'BPKB asli + fotokopi (atau surat keterangan leasing)',
                    'STPLK asli + e-KTP pemilik sesuai STNK',
                ],
                'radar_warning' => 'Gesek cek fisik kendaraan resmi GRATIS (Rp 0). Jangan bayar jasa cek fisik di luar loket.',
                'anti_pungli_script' => 'Mohon maaf Pak, cek fisik kendaraan di Samsat sesuai ketentuan gratis Rp 0 dan PNBP cetak STNK motor Rp 100.000 dibayar di kasir bank.',
                'studio_url' => route('studio', ['template' => 'kuasa']),
                'office' => $this->officePayload($samsat, $home),
                'alternative' => [
                    'reason' => 'Loket cek fisik penuh atau jam mepet? Dialihkan ke Samsat Terpadu / MPP terdekat.',
                    'office' => $altStnk,
                ],
            ];
        }

        if (in_array('atm', $selectedCards, true)) {
            $reqAtm = in_array('ktp', $selectedCards, true) ? ['ktp'] : [];
            if (in_array('ktp', $selectedCards, true)) {
                $dependencies[] = ['from' => 'ktp', 'to' => 'atm', 'label' => 'Cetak ulang ATM butuh e-KTP'];
            }

            $bankOffice = $this->syntheticOffice(
                'Cabang Bank / CS Digital '.$city,
                'Layanan Penggantian ATM & BPJS',
                $city,
                $home['lat'] - 0.005,
                $home['lng'] - 0.006,
                97,
                'Blokir ATM instan via Mobile Banking / Call Center dalam 2 menit sebelum ke cabang.'
            );
            $altBank = $this->syntheticOffice(
                'Mesin CS Digital 24 Jam '.$city,
                'Cetak Kartu ATM Mandiri (Self-Service)',
                $city,
                $home['lat'] + 0.004,
                $home['lng'] - 0.004,
                99,
                'Cetak kartu ATM baru di mesin CS Digital hanya butuh e-KTP & sidik jari (±5 menit).'
            );

            $steps[] = [
                'id' => 'step-atm',
                'card_key' => 'atm',
                'card_label' => 'ATM / BPJS',
                'is_prerequisite' => false,
                'title' => 'Blokir & Cetak Ulang ATM / JKN',
                'subtitle' => 'Blokir langsung di HP, cetak kartu baru via CS Digital',
                'fee' => 'Rp 0 – Rp 20.000 (Resmi Bank)',
                'fee_amount' => 15000,
                'legal_basis' => 'Standar Perlindungan Konsumen OJK & Mobile JKN BPJS (Kartu Digital Sah)',
                'duration_min' => 20,
                'open_hour' => 8,
                'close_hour' => 15,
                'break_start' => null,
                'break_end' => null,
                'requires' => $reqAtm,
                'requirements' => [
                    'Blokir kartu lama segera lewat Mobile Banking / Call Center',
                    'e-KTP asli untuk verifikasi sidik jari di mesin CS Digital',
                    'Kartu BPJS Kesehatan kini cukup pakai Mobile JKN (tak perlu cetak fisik)',
                ],
                'radar_warning' => 'Jangan pernah berikan PIN/OTP ke siapa pun. Untuk BPJS, kartu digital di aplikasi Mobile JKN 100% sah.',
                'anti_pungli_script' => 'Saya ingin cetak ulang kartu ATM menggunakan mesin CS Digital / loket resmi sesuai tarif resmi bank.',
                'studio_url' => route('diagnose', ['q' => 'Dompet hilang isinya KTP, SIM C, dan STNK']),
                'office' => $bankOffice,
                'alternative' => [
                    'reason' => 'Antrean teller cabang panjang? Gunakan Mesin CS Digital 24 Jam terdekat (5 menit selesai).',
                    'office' => $altBank,
                ],
            ];
        }

        // Compute realistic schedule based on startHour + break time
        $scheduledSteps = $this->computeSchedule($steps, $startHour);
        $totalFee = array_sum(array_column($steps, 'fee_amount'));
        $maxDay = empty($scheduledSteps) ? 1 : max(array_column($scheduledSteps, 'day'));

        return [
            'city' => $city,
            'home' => $home,
            'start_hour' => $startHour,
            'selected_cards' => $selectedCards,
            'total_fee' => $totalFee,
            'total_days' => $maxDay,
            'dependencies' => $dependencies,
            'steps' => $scheduledSteps,
        ];
    }

    private function computeSchedule(array $steps, int $startHour): array
    {
        $cursorMin = $startHour * 60;
        $day = 1;
        $result = [];

        foreach ($steps as $idx => $step) {
            // Travel buffer between stops (~15 minutes)
            if ($idx > 0) {
                $cursorMin += 15;
            }

            // Respect lunch break 12:00-13:00 if office has one
            if ($step['break_start'] !== null && $cursorMin >= ($step['break_start'] * 60) && $cursorMin < ($step['break_end'] * 60)) {
                $cursorMin = $step['break_end'] * 60;
            }

            // If past closing hour, roll over to Day 2 at 08:00
            if ($step['close_hour'] < 24 && ($cursorMin + $step['duration_min']) > ($step['close_hour'] * 60)) {
                $day++;
                $cursorMin = max(8, $step['open_hour']) * 60;
            }

            $endMin = $cursorMin + $step['duration_min'];
            $isOpenAtStart = ($startHour >= $step['open_hour'] && $startHour < $step['close_hour']);

            $step['order'] = $idx + 1;
            $step['day'] = $day;
            $step['eta_start'] = sprintf('%02d:%02d', intdiv($cursorMin, 60), $cursorMin % 60);
            $step['eta_end'] = sprintf('%02d:%02d', intdiv($endMin, 60), $endMin % 60);
            $step['is_open_now'] = $isOpenAtStart;

            $result[] = $step;
            $cursorMin = $endMin;
        }

        return $result;
    }

    private function officePayload(PublicOffice $office, array $home): array
    {
        $dist = $this->haversineKm($home['lat'], $home['lng'], (float) $office->latitude, (float) $office->longitude);

        return $office->toMapPayload($dist);
    }

    private function syntheticOffice(
        string $name,
        string $category,
        string $city,
        float $lat,
        float $lng,
        int $cleanRate,
        string $note
    ): array {
        $radar = $cleanRate >= 90 ? 'green' : ($cleanRate >= 70 ? 'yellow' : ($cleanRate >= 40 ? 'red' : 'black'));

        return [
            'id' => crc32($name),
            'name' => $name,
            'slug' => str()->slug($name),
            'type' => 'mpp',
            'category_label' => $category,
            'city' => $city,
            'address' => 'Kawasan Pusat Layanan Terpadu, Kota '.$city,
            'lat' => round($lat, 6),
            'lng' => round($lng, 6),
            'opening_hours' => 'Senin–Jumat, 08.00–15.00 WIB',
            'clean_rate' => $cleanRate,
            'reports_count' => 24,
            'pungli_note' => $note,
            'radar_level' => $radar,
            'radar_label' => $radar === 'green' ? 'Bersih' : 'Waspada',
            'distance_km' => 1.8,
        ];
    }

    private function haversineKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
