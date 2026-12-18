<?php

namespace App\Http\Controllers;

use App\Models\LoketPulse;
use App\Models\PublicOffice;
use App\Services\GooglePlacesService;
use App\Services\LoketTelemetryService;
use App\Services\PublicServiceSearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class MapController extends Controller
{
    public function __construct(
        private readonly LoketTelemetryService $telemetry,
        private readonly PublicServiceSearchService $serviceSearch,
        private readonly GooglePlacesService $googlePlaces,
    ) {}

    private const CITY_CENTERS = [
        'Semarang' => ['lat' => -6.9932, 'lng' => 110.4203],
        'Purwokerto' => ['lat' => -7.4243, 'lng' => 109.2391],
        'Banda Aceh' => ['lat' => 5.5483, 'lng' => 95.3238],
        'Medan' => ['lat' => 3.5952, 'lng' => 98.6722],
        'Palembang' => ['lat' => -2.9761, 'lng' => 104.7754],
        'Jakarta' => ['lat' => -6.2088, 'lng' => 106.8456],
        'Bandung' => ['lat' => -6.9175, 'lng' => 107.6191],
        'Solo' => ['lat' => -7.5755, 'lng' => 110.8243],
        'Yogyakarta' => ['lat' => -7.7956, 'lng' => 110.3695],
        'Surabaya' => ['lat' => -7.2575, 'lng' => 112.7521],
        'Denpasar' => ['lat' => -8.6705, 'lng' => 115.2126],
        'Pontianak' => ['lat' => -0.0263, 'lng' => 109.3425],
        'Balikpapan' => ['lat' => -1.2379, 'lng' => 116.8529],
        'Makassar' => ['lat' => -5.1477, 'lng' => 119.4327],
        'Manado' => ['lat' => 1.4748, 'lng' => 124.8421],
        'Kupang' => ['lat' => -10.1772, 'lng' => 123.6070],
        'Ambon' => ['lat' => -3.6954, 'lng' => 128.1814],
        'Jayapura' => ['lat' => -2.5916, 'lng' => 140.6690],
        'Merauke' => ['lat' => -8.4932, 'lng' => 140.4018],
    ];

    public function index(Request $request): View
    {
        $cities = array_keys(self::CITY_CENTERS);
        $initialQuery = trim((string) $request->query('q', ''));
        $requestedCity = trim((string) $request->query('city', ''));
        $detectedFromQuery = $this->serviceSearch->detectCityFromQuery($initialQuery);

        $defaultCity = 'Semarang';
        if ($detectedFromQuery !== null && isset(self::CITY_CENTERS[$detectedFromQuery])) {
            $defaultCity = $detectedFromQuery;
        } elseif ($requestedCity !== '' && isset(self::CITY_CENTERS[$requestedCity])) {
            $defaultCity = $requestedCity;
        }

        $ref = self::CITY_CENTERS[$defaultCity];

        $offices = PublicOffice::where('city', $defaultCity)
            ->where('is_active', true)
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
            $payload = $item['model']->toMapPayload($item['dist'], 'city_center');
            $payload['telemetry'] = $this->telemetry->summarizeOffice(
                $item['model'],
                $pulsesByOffice->get($item['model']->id, collect()),
                $cityOfficeModels
            );

            return $payload;
        })->values();

        $allOfficesCatalog = PublicOffice::where('is_active', true)
            ->orderBy('city')
            ->orderBy('name')
            ->get()
            ->map(function (PublicOffice $o) {
                $refCity = self::CITY_CENTERS[$o->city] ?? ['lat' => $o->latitude, 'lng' => $o->longitude];
                $dist = $this->haversineKm($refCity['lat'], $refCity['lng'], $o->latitude, $o->longitude);

                return $o->toMapPayload($dist, 'city_center');
            })
            ->values();

        return view('pages.maps', [
            'cities' => $cities,
            'cityCenters' => self::CITY_CENTERS,
            'initialCity' => $defaultCity,
            'initialQuery' => $initialQuery,
            'initialOffices' => $initialOffices,
            'allOfficesCatalog' => $allOfficesCatalog,
            'initialAlerts' => $this->telemetry->cityAlerts($defaultCity),
            'googlePlacesConfigured' => $this->googlePlaces->isConfigured(),
        ]);
    }

    /**
     * Search public offices, resolve natural Indonesian service intents
     * (e.g. "buat KTP di Purwokerto", "ingin buat SIM", "dompet hilang"),
     * strictly filter by supported services, and sort by relevance / distance / score.
     */
    public function search(Request $request): JsonResponse
    {
        $rawQ = trim((string) $request->query('q', ''));
        $q = mb_strtolower($rawQ);
        $lat = $request->query('lat') !== null && $request->query('lat') !== '' ? (float) $request->query('lat') : null;
        $lng = $request->query('lng') !== null && $request->query('lng') !== '' ? (float) $request->query('lng') : null;
        $requestedCity = trim((string) $request->query('city', ''));
        $serviceFilter = trim((string) $request->query('service', ''));
        $radarFilter = trim((string) $request->query('radar', 'all'));
        $sort = trim((string) $request->query('sort', 'relevant'));
        $maxDistanceKm = $request->query('max_distance') !== null && is_numeric($request->query('max_distance'))
            ? (float) $request->query('max_distance')
            : null;

        // Detect city mention inside natural query (e.g. "buat KTP di Purwokerto")
        $detectedCity = $this->serviceSearch->detectCityFromQuery($rawQ);
        $effectiveCity = $detectedCity ?? $requestedCity;

        $query = PublicOffice::query()->where('is_active', true);
        if ($effectiveCity !== '' && $effectiveCity !== 'Semua') {
            $query->where('city', $effectiveCity);
        }

        $allOffices = $query->get();

        // Compute Haversine distance from user GPS (only if user opted in) or city center
        $distanceBasis = ($lat !== null && $lng !== null) ? 'gps' : 'city_center';
        $refLat = $lat;
        $refLng = $lng;
        if ($refLat === null || $refLng === null) {
            if ($effectiveCity !== '' && isset(self::CITY_CENTERS[$effectiveCity])) {
                $refLat = self::CITY_CENTERS[$effectiveCity]['lat'];
                $refLng = self::CITY_CENTERS[$effectiveCity]['lng'];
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

        // Detect structured civic service intent & clarification options
        $intent = $this->serviceSearch->detectIntent($rawQ, $serviceFilter);
        $journey = $this->serviceSearch->buildJourney(
            $intent,
            $withDistance,
            $effectiveCity !== '' ? $effectiveCity : 'Semarang',
            $distanceBasis
        );

        $strippedQ = $this->serviceSearch->stripLocationTerms($rawQ);

        // Apply strict service relevance + radar + distance filters
        $filtered = $withDistance->filter(function (array $item) use ($radarFilter, $strippedQ, $intent, $maxDistanceKm) {
            /** @var PublicOffice $office */
            $office = $item['model'];

            if ($radarFilter !== 'all' && $radarFilter !== '' && $office->radar_level !== $radarFilter) {
                return false;
            }

            if ($maxDistanceKm !== null && $maxDistanceKm > 0 && $item['distance_km'] > $maxDistanceKm) {
                return false;
            }

            // Strictly validate office supports the requested service intent!
            if ($intent !== null) {
                return $this->serviceSearch->officeSupportsIntent($office, $intent);
            }

            if ($strippedQ !== '') {
                $haystack = mb_strtolower(
                    $office->name.' '.$office->category_label.' '.$office->city.' '.$office->address.' '.implode(' ', $office->services ?? [])
                );

                return str_contains($haystack, $strippedQ);
            }

            return true;
        })->values();

        // Apply requested sorting
        $sorted = match ($sort) {
            'clean_rate' => $filtered->sortByDesc(fn (array $item) => $item['model']->clean_rate)->values(),
            'name' => $filtered->sortBy(fn (array $item) => mb_strtolower($item['model']->name))->values(),
            default => $filtered->sortBy('distance_km')->values(),
        };

        $allOfficeModels = $sorted->pluck('model');
        $pulsesByOffice = LoketPulse::active()
            ->whereIn('public_office_id', $allOfficeModels->pluck('id'))
            ->latest('created_at')
            ->get()
            ->groupBy('public_office_id');

        $payloads = $sorted->map(function (array $item) use ($pulsesByOffice, $allOffices, $distanceBasis) {
            $payload = $item['model']->toMapPayload($item['distance_km'], $distanceBasis);
            $sameCity = $allOffices->where('city', $item['model']->city);
            $payload['telemetry'] = $this->telemetry->summarizeOffice(
                $item['model'],
                $pulsesByOffice->get($item['model']->id, collect()),
                $sameCity
            );

            return $payload;
        })->values();

        // Optional live Google Places enrichment ONLY when API key & billing are configured
        $externalPlaces = [];
        if ($this->googlePlaces->isConfigured() && $rawQ !== '') {
            $externalPlaces = $this->googlePlaces->searchText($rawQ, $refLat, $refLng, 4);
        }

        $alertCity = ($effectiveCity !== '' && $effectiveCity !== 'Semua') ? $effectiveCity : 'Semarang';

        return response()->json([
            'reference' => [
                'lat' => $refLat,
                'lng' => $refLng,
                'basis' => $distanceBasis,
            ],
            'detected_city' => $detectedCity,
            'effective_city' => $effectiveCity !== '' ? $effectiveCity : 'Semarang',
            'intent' => $intent,
            'journey' => $journey,
            'total_count' => $payloads->count(),
            'offices' => $payloads,
            'alerts' => $this->telemetry->cityAlerts($alertCity),
            'places_provider' => [
                'name' => $this->googlePlaces->providerName(),
                'configured' => $this->googlePlaces->isConfigured(),
                'external_candidates' => $externalPlaces,
            ],
        ]);
    }

    /**
     * Resolve a multi-step service journey for a query and city (used by Diagnose flow).
     */
    public function journeyForQuery(string $query, string $city = 'Semarang'): ?array
    {
        $rawQ = trim($query);
        if ($rawQ === '') {
            return null;
        }

        $detectedCity = $this->serviceSearch->detectCityFromQuery($rawQ);
        $targetCity = $detectedCity ?? $city;

        $offices = PublicOffice::where('city', $targetCity)->get();
        if ($offices->isEmpty()) {
            $targetCity = 'Semarang';
            $offices = PublicOffice::where('city', $targetCity)->get();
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

        $intent = $this->serviceSearch->detectIntent($rawQ);
        $journey = $this->serviceSearch->buildJourney($intent, $withDistance, $targetCity, 'city_center');
        if ($journey === null || empty($journey['steps'])) {
            return null;
        }

        $stepsWithOffice = array_values(array_filter(
            $journey['steps'],
            fn (array $step) => ! empty($step['office'])
        ));
        if ($stepsWithOffice === []) {
            return null;
        }

        foreach ($stepsWithOffice as $idx => &$step) {
            $step['step'] = $idx + 1;
        }
        unset($step);

        $journey['steps'] = $stepsWithOffice;

        return $journey;
    }

    /**
     * Fetch fresh Google Maps Platform Places (New) details & photos for a specific office on demand.
     * Only stores allowed `provider_place_id`; never caches prohibited photo binaries permanently.
     */
    public function officeLivePlace(PublicOffice $office): JsonResponse
    {
        if (! $this->googlePlaces->isConfigured()) {
            return response()->json([
                'configured' => false,
                'office_id' => $office->id,
                'photos' => [],
                'message' => 'Google Maps Places API belum dikonfigurasi. Isi GOOGLE_MAPS_PLACES_ENABLED=true dan GOOGLE_MAPS_PLACES_API_KEY di .env untuk memuat foto asli Google Maps.',
            ]);
        }

        $place = null;
        if (! empty($office->provider_place_id)) {
            $place = $this->googlePlaces->getPlaceDetails($office->provider_place_id);
        }

        if ($place === null) {
            $candidates = $this->googlePlaces->searchText(
                $office->name.' '.$office->city,
                (float) $office->latitude,
                (float) $office->longitude,
                1
            );
            $place = $candidates[0] ?? null;

            // Saving `place_id` is explicitly permitted by Google Maps Platform Terms
            if ($place !== null && ! empty($place['provider_place_id']) && $office->provider_place_id !== $place['provider_place_id']) {
                $office->forceFill(['provider_place_id' => $place['provider_place_id']])->save();
            }
        }

        if ($place === null) {
            return response()->json([
                'configured' => true,
                'found' => false,
                'office_id' => $office->id,
                'photos' => [],
            ]);
        }

        return response()->json([
            'configured' => true,
            'found' => true,
            'office_id' => $office->id,
            'provider' => 'google_places',
            'provider_place_id' => $place['provider_place_id'],
            'google_maps_uri' => $place['google_maps_uri'],
            'rating' => $place['rating'],
            'user_rating_count' => $place['user_rating_count'],
            'open_now' => $place['open_now'],
            'weekday_hours' => $place['weekday_hours'],
            'phone' => $place['phone'],
            'website_uri' => $place['website_uri'],
            'photos' => $place['photos'],
            'last_fetched_at' => $place['last_fetched_at'],
        ]);
    }

    /**
     * On-demand Google Places (New) photo media streaming proxy (only active when configured).
     */
    public function placePhoto(Request $request): Response|JsonResponse
    {
        if (! $this->googlePlaces->isConfigured()) {
            return response()->json([
                'message' => 'Google Maps Places API belum dikonfigurasi pada server.',
            ], 503);
        }

        $photoName = trim((string) $request->query('name', ''));
        $maxWidth = (int) $request->query('w', 800);

        $media = $this->googlePlaces->fetchPhotoMedia($photoName, $maxWidth);
        if ($media === null) {
            return response()->json(['message' => 'Foto tidak tersedia.'], 404);
        }

        return response($media['body'], 200, [
            'Content-Type' => $media['content_type'],
            'Cache-Control' => 'private, max-age=300',
        ]);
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
