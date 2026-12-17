<?php

namespace App\Http\Controllers;

use App\Models\LoketPulse;
use App\Models\PublicOffice;
use App\Services\LoketTelemetryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MapController extends Controller
{
    public function __construct(
        private readonly LoketTelemetryService $telemetry
    ) {}

    private const CITY_CENTERS = [
        'Semarang' => ['lat' => -6.9932, 'lng' => 110.4203],
        'Jakarta' => ['lat' => -6.2088, 'lng' => 106.8456],
        'Bandung' => ['lat' => -6.9175, 'lng' => 107.6191],
        'Surabaya' => ['lat' => -7.2575, 'lng' => 112.7521],
        'Yogyakarta' => ['lat' => -7.7956, 'lng' => 110.3695],
        'Medan' => ['lat' => 3.5952, 'lng' => 98.6722],
        'Makassar' => ['lat' => -5.1477, 'lng' => 119.4327],
        'Denpasar' => ['lat' => -8.6705, 'lng' => 115.2126],
        'Balikpapan' => ['lat' => -1.2379, 'lng' => 116.8529],
        'Jayapura' => ['lat' => -2.5916, 'lng' => 140.6690],
    ];

    public function index(Request $request): View
    {
        $cities = array_keys(self::CITY_CENTERS);
        $initialQuery = trim((string) $request->query('q', ''));
        $defaultCity = 'Semarang';
        $ref = self::CITY_CENTERS[$defaultCity];

        $offices = PublicOffice::where('city', $defaultCity)
            ->get()
            ->map(fn (PublicOffice $o) => [
                'model' => $o,
                'dist' => $this->haversineKm($ref['lat'], $ref['lng'], $o->latitude, $o->longitude),
            ])
            ->sortBy('dist')
            ->values();

        $cityOfficeModels = $offices->pluck('model');
        $pulsesByOffice = LoketPulse::active()
            ->whereIn('public_office_id', $cityOfficeModels->pluck('id'))
            ->latest('created_at')
            ->get()
            ->groupBy('public_office_id');

        $initialOffices = $offices->map(function (array $item) use ($pulsesByOffice, $cityOfficeModels) {
            $payload = $item['model']->toMapPayload($item['dist']);
            $payload['telemetry'] = $this->telemetry->summarizeOffice(
                $item['model'],
                $pulsesByOffice->get($item['model']->id, collect()),
                $cityOfficeModels
            );

            return $payload;
        })->values();

        return view('pages.maps', [
            'cities' => $cities,
            'cityCenters' => self::CITY_CENTERS,
            'initialQuery' => $initialQuery,
            'initialOffices' => $initialOffices,
            'initialAlerts' => $this->telemetry->cityAlerts($defaultCity),
        ]);
    }

    /**
     * Search public offices or resolve a multi-step service journey (e.g. "ingin buat SIM")
     * sorted by exact distance from the user's GPS coordinates.
     */
    public function search(Request $request): JsonResponse
    {
        $q = mb_strtolower(trim((string) $request->query('q', '')));
        $lat = $request->query('lat') !== null ? (float) $request->query('lat') : null;
        $lng = $request->query('lng') !== null ? (float) $request->query('lng') : null;
        $city = trim((string) $request->query('city', ''));
        $radarFilter = trim((string) $request->query('radar', 'all'));

        $query = PublicOffice::query();
        if ($city !== '' && $city !== 'Semua') {
            $query->where('city', $city);
        }

        $allOffices = $query->get();

        // Compute Haversine distance if GPS or city center is provided
        $refLat = $lat;
        $refLng = $lng;
        if ($refLat === null || $refLng === null) {
            if ($city !== '' && isset(self::CITY_CENTERS[$city])) {
                $refLat = self::CITY_CENTERS[$city]['lat'];
                $refLng = self::CITY_CENTERS[$city]['lng'];
            } else {
                $refLat = self::CITY_CENTERS['Semarang']['lat'];
                $refLng = self::CITY_CENTERS['Semarang']['lng'];
            }
        }

        $withDistance = $allOffices->map(function (PublicOffice $office) use ($refLat, $refLng) {
            $dist = $this->haversineKm($refLat, $refLng, $office->latitude, $office->longitude);

            return [
                'model' => $office,
                'distance_km' => $dist,
            ];
        })->sortBy('distance_km')->values();

        // Detect multi-step journey intent (e.g., "ingin buat sim", "dompet hilang", "bikin paspor")
        $journey = $this->resolveJourney($q, $withDistance);

        // Apply radar color filter to general office list
        $filtered = $withDistance->filter(function (array $item) use ($radarFilter, $q, $journey) {
            /** @var PublicOffice $office */
            $office = $item['model'];
            if ($radarFilter !== 'all' && $office->radar_level !== $radarFilter) {
                return false;
            }
            if ($q !== '' && $journey === null) {
                $haystack = mb_strtolower($office->name.' '.$office->category_label.' '.$office->city.' '.implode(' ', $office->services ?? []));

                return str_contains($haystack, $q);
            }

            return true;
        })->values();

        $allOfficeModels = $filtered->pluck('model');
        $pulsesByOffice = LoketPulse::active()
            ->whereIn('public_office_id', $allOfficeModels->pluck('id'))
            ->latest('created_at')
            ->get()
            ->groupBy('public_office_id');

        $payloads = $filtered->map(function (array $item) use ($pulsesByOffice, $allOffices) {
            $payload = $item['model']->toMapPayload($item['distance_km']);
            $sameCity = $allOffices->where('city', $item['model']->city);
            $payload['telemetry'] = $this->telemetry->summarizeOffice(
                $item['model'],
                $pulsesByOffice->get($item['model']->id, collect()),
                $sameCity
            );

            return $payload;
        })->values();

        return response()->json([
            'reference' => ['lat' => $refLat, 'lng' => $refLng],
            'journey' => $journey,
            'offices' => $payloads,
            'alerts' => $this->telemetry->cityAlerts($city !== '' ? $city : 'Semarang'),
        ]);
    }

    public function journeyForQuery(string $query, string $city = 'Semarang'): ?array
    {
        $q = mb_strtolower(trim($query));
        if ($q === '') {
            return null;
        }

        $offices = PublicOffice::where('city', $city)->get();
        if ($offices->isEmpty()) {
            $offices = PublicOffice::where('city', 'Semarang')->get();
        }
        if ($offices->isEmpty()) {
            return null;
        }

        $refLat = (float) $offices->avg('latitude');
        $refLng = (float) $offices->avg('longitude');

        $withDistance = $offices->map(function (PublicOffice $office) use ($refLat, $refLng) {
            return [
                'model' => $office,
                'distance_km' => $this->haversineKm($refLat, $refLng, $office->latitude, $office->longitude),
            ];
        })->sortBy('distance_km')->values();

        return $this->resolveJourney($q, $withDistance);
    }

    private function resolveJourney(string $q, $sortedOffices): ?array
    {
        if ($q === '') {
            return null;
        }

        $findNearest = function (array $types, ?string $serviceTag = null) use ($sortedOffices) {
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

        // 1. "ingin buat SIM" / "bikin SIM" / "SIM C" / "SIM A"
        if (str_contains($q, 'sim') && ! str_contains($q, 'dompet') && ! str_contains($q, 'hilang')) {
            $step1 = $findNearest(['klinik_sim']);
            $step2 = $findNearest(['satpas'], 'sim-ujian') ?? $findNearest(['satpas']);
            $step3 = $findNearest(['mpp'], 'sim-cetak') ?? $findNearest(['satpas'], 'sim-cetak');

            $steps = [];
            if ($step1) {
                $steps[] = [
                    'step' => 1,
                    'title' => 'Tes Kesehatan & Psikologi SIM',
                    'desc' => 'Ambil surat keterangan sehat jasmani (dokter) dan hasil tes psikologi sebagai syarat wajib mendaftar SIM.',
                    'fee' => 'Rp 50.000 – Rp 100.000 (Resmi Klinik)',
                    'office' => $step1['model']->toMapPayload($step1['distance_km']),
                ];
            }
            if ($step2) {
                $steps[] = [
                    'step' => 2,
                    'title' => 'Ujian Teori & Praktik Motor/Mobil',
                    'desc' => 'Lakukan registrasi berkas, ujian teori komputer, dan ujian praktik lapangan sirkuit di Satpas.',
                    'fee' => 'PNBP SIM C Rp 100.000 / SIM A Rp 120.000',
                    'office' => $step2['model']->toMapPayload($step2['distance_km']),
                ];
            }
            if ($step3) {
                $steps[] = [
                    'step' => 3,
                    'title' => 'Foto Biometrik & Cetak Kartu SIM',
                    'desc' => 'Setelah lulus ujian praktik, lakukan foto sidik jari & pencetakan fisik kartu SIM di loket cetak.',
                    'fee' => 'Sudah termasuk PNBP (Rp 0 tambahan)',
                    'office' => $step3['model']->toMapPayload($step3['distance_km']),
                ];
            }

            if (! empty($steps)) {
                return [
                    'title' => 'Alur Lokasi Pembuatan SIM Terdekat',
                    'summary' => 'Ikuti 3 titik lokasi berurutan dari tes kesehatan, ujian praktik, hingga cetak kartu SIM.',
                    'diagnose_url' => route('diagnose', ['q' => 'Buat SIM C baru']),
                    'steps' => $steps,
                ];
            }
        }

        // 2. "dompet hilang" / "KTP hilang"
        if (str_contains($q, 'dompet') || (str_contains($q, 'ktp') && str_contains($q, 'hilang'))) {
            $step1 = $findNearest(['polsek']);
            $step2 = $findNearest(['dukcapil', 'mpp'], 'ktp') ?? $findNearest(['dukcapil', 'mpp']);
            $step3 = $findNearest(['satpas']);

            $steps = [];
            if ($step1) {
                $steps[] = [
                    'step' => 1,
                    'title' => 'Buat Surat Kehilangan (STPLK)',
                    'desc' => 'Lapor ke SPKT Polsek terdekat untuk mendapatkan surat keterangan kehilangan resmi.',
                    'fee' => 'Rp 0 (Gratis)',
                    'office' => $step1['model']->toMapPayload($step1['distance_km']),
                ];
            }
            if ($step2) {
                $steps[] = [
                    'step' => 2,
                    'title' => 'Cetak Ulang e-KTP',
                    'desc' => 'Bawa STPLK & KK ke Disdukcapil atau Mal Pelayanan Publik untuk cetak ulang e-KTP.',
                    'fee' => 'Rp 0 (Gratis UU Adminduk)',
                    'office' => $step2['model']->toMapPayload($step2['distance_km']),
                ];
            }
            if ($step3 && str_contains($q, 'dompet')) {
                $steps[] = [
                    'step' => 3,
                    'title' => 'Urus Penggantian SIM / STNK',
                    'desc' => 'Setelah e-KTP jadi, lanjut ke Satpas/Samsat untuk penggantian SIM atau STNK yang hilang.',
                    'fee' => 'Sesuai PNBP resmi',
                    'office' => $step3['model']->toMapPayload($step3['distance_km']),
                ];
            }

            if (! empty($steps)) {
                return [
                    'title' => 'Alur Lokasi Urus Dompet / e-KTP Hilang',
                    'summary' => 'Mulai dari Polsek (STPLK) sebelum ke Disdukcapil/MPP agar berkas langsung diterima.',
                    'diagnose_url' => route('diagnose', ['q' => 'Dompet hilang isinya KTP, SIM C, dan STNK']),
                    'steps' => $steps,
                ];
            }
        }

        // 3. "paspor"
        if (str_contains($q, 'paspor')) {
            $step1 = $findNearest(['imigrasi', 'mpp'], 'paspor') ?? $findNearest(['imigrasi']);
            if ($step1) {
                return [
                    'title' => 'Lokasi Pengurusan Paspor Terdekat',
                    'summary' => 'Daftar antrean lewat aplikasi M-Paspor lalu datang ke Kantor Imigrasi untuk wawancara & foto.',
                    'diagnose_url' => route('diagnose', ['q' => 'Bikin Paspor baru']),
                    'steps' => [[
                        'step' => 1,
                        'title' => 'Wawancara, Biometrik & Pengambilan Paspor',
                        'desc' => 'Bawa e-KTP, KK, Akta Lahir/Ijazah asli dan bukti kode billing M-Paspor.',
                        'fee' => 'Rp 350.000 (Biasa) / Rp 650.000 (E-Paspor)',
                        'office' => $step1['model']->toMapPayload($step1['distance_km']),
                    ]],
                ];
            }
        }

        // 4. "skck"
        if (str_contains($q, 'skck')) {
            $step1 = $findNearest(['polsek']);
            if ($step1) {
                return [
                    'title' => 'Lokasi Pembuatan SKCK Terdekat',
                    'summary' => 'Datang ke loket SKCK Polsek/Polres membawa KTP, KK, Akta Lahir, dan pasfoto latar merah.',
                    'diagnose_url' => route('diagnose', ['q' => 'Buat SKCK']),
                    'steps' => [[
                        'step' => 1,
                        'title' => 'Loket Pelayanan SKCK Kepolisian',
                        'desc' => 'Serahkan berkas atau kode registrasi SuperApp Presisi di loket SKCK.',
                        'fee' => 'Rp 30.000 (PNBP Resmi)',
                        'office' => $step1['model']->toMapPayload($step1['distance_km']),
                    ]],
                ];
            }
        }

        // 5. "nib" / "umkm" / "oss"
        if (str_contains($q, 'nib') || str_contains($q, 'umkm') || str_contains($q, 'oss')) {
            $step1 = $findNearest(['mpp']);
            if ($step1) {
                return [
                    'title' => 'Pendampingan NIB UMKM (OSS) Terdekat',
                    'summary' => 'Selain online lewat oss.go.id, Anda bisa dibantu gratis di loket DPMPTSP Mal Pelayanan Publik.',
                    'diagnose_url' => route('diagnose', ['q' => 'Daftar NIB UMKM gratis lewat OSS']),
                    'steps' => [[
                        'step' => 1,
                        'title' => 'Loket Pendampingan OSS / NIB UMKM',
                        'desc' => 'Bawa e-KTP, email aktif, dan data usaha. Penerbitan NIB gratis dan selesai di tempat.',
                        'fee' => 'Rp 0 (Gratis)',
                        'office' => $step1['model']->toMapPayload($step1['distance_km']),
                    ]],
                ];
            }
        }

        return null;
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
