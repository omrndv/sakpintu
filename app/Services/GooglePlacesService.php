<?php

namespace App\Services;

use App\Contracts\PlaceProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Legal server-side adapter for Google Maps Platform Places API (New).
 *
 * - Uses strict X-Goog-FieldMask headers (never wildcard `*`) to control billing & payload size.
 * - Never scrapes Google Maps pages or hotlinks unauthorized images.
 * - Preserves authorAttributions and Google Maps URI per Google Maps Platform Terms.
 * - Falls back cleanly when API key / billing is not configured.
 */
class GooglePlacesService implements PlaceProviderInterface
{
    public function providerName(): string
    {
        return 'google_places';
    }

    public function isConfigured(): bool
    {
        $enabled = (bool) config('services.google_places.enabled', false);
        $apiKey = trim((string) config('services.google_places.api_key', ''));

        return $enabled && $apiKey !== '';
    }

    public function searchText(string $query, ?float $lat = null, ?float $lng = null, int $maxResults = 6): array
    {
        if (! $this->isConfigured() || trim($query) === '') {
            return [];
        }

        $baseUrl = rtrim((string) config('services.google_places.base_url', 'https://places.googleapis.com/v1'), '/');
        $timeout = max(3, (int) config('services.google_places.timeout', 8));

        $payload = [
            'textQuery' => trim($query),
            'languageCode' => (string) config('services.google_places.language_code', 'id'),
            'regionCode' => (string) config('services.google_places.region_code', 'ID'),
            'maxResultCount' => max(1, min(10, $maxResults)),
        ];

        if ($lat !== null && $lng !== null) {
            $payload['locationBias'] = [
                'circle' => [
                    'center' => [
                        'latitude' => $lat,
                        'longitude' => $lng,
                    ],
                    'radius' => 15000.0,
                ],
            ];
        }

        $fieldMask = implode(',', [
            'places.id',
            'places.displayName',
            'places.formattedAddress',
            'places.location',
            'places.rating',
            'places.userRatingCount',
            'places.googleMapsUri',
            'places.websiteUri',
            'places.nationalPhoneNumber',
            'places.regularOpeningHours.weekdayDescriptions',
            'places.currentOpeningHours.openNow',
            'places.photos.name',
            'places.photos.widthPx',
            'places.photos.heightPx',
            'places.photos.authorAttributions',
        ]);

        try {
            $response = Http::timeout($timeout)
                ->withHeaders([
                    'X-Goog-Api-Key' => (string) config('services.google_places.api_key'),
                    'X-Goog-FieldMask' => $fieldMask,
                ])
                ->post("{$baseUrl}/places:searchText", $payload);

            if (! $response->successful()) {
                Log::warning('Google Places searchText returned non-2xx response.', [
                    'status' => $response->status(),
                ]);

                return [];
            }

            $places = $response->json('places', []);
            if (! is_array($places)) {
                return [];
            }

            return array_values(array_filter(array_map(
                fn (array $place) => $this->normalizePlace($place),
                $places
            )));
        } catch (\Throwable $e) {
            Log::warning('Google Places searchText request failed.', [
                'error' => $e->getMessage(),
            ]);

            return [];
        }
    }

    public function getPlaceDetails(string $placeId): ?array
    {
        if (! $this->isConfigured() || trim($placeId) === '') {
            return null;
        }

        $baseUrl = rtrim((string) config('services.google_places.base_url', 'https://places.googleapis.com/v1'), '/');
        $timeout = max(3, (int) config('services.google_places.timeout', 8));
        $safeId = preg_replace('/[^A-Za-z0-9_\-]/', '', $placeId) ?: '';
        if ($safeId === '') {
            return null;
        }

        $fieldMask = implode(',', [
            'id',
            'displayName',
            'formattedAddress',
            'location',
            'rating',
            'userRatingCount',
            'googleMapsUri',
            'websiteUri',
            'nationalPhoneNumber',
            'regularOpeningHours.weekdayDescriptions',
            'currentOpeningHours.openNow',
            'photos.name',
            'photos.widthPx',
            'photos.heightPx',
            'photos.authorAttributions',
        ]);

        try {
            $response = Http::timeout($timeout)
                ->withHeaders([
                    'X-Goog-Api-Key' => (string) config('services.google_places.api_key'),
                    'X-Goog-FieldMask' => $fieldMask,
                ])
                ->get("{$baseUrl}/places/{$safeId}", [
                    'languageCode' => (string) config('services.google_places.language_code', 'id'),
                    'regionCode' => (string) config('services.google_places.region_code', 'ID'),
                ]);

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();

            return is_array($data) ? $this->normalizePlace($data) : null;
        } catch (\Throwable $e) {
            Log::warning('Google Places getPlaceDetails failed.', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function fetchPhotoMedia(string $photoName, int $maxWidthPx = 800): ?array
    {
        if (! $this->isConfigured()) {
            return null;
        }

        // Strict validation: Google Places (New) photo resource format `places/{place_id}/photos/{photo_ref}`
        if (! preg_match('#^places/[A-Za-z0-9_\-]+/photos/[A-Za-z0-9_\-]+$#', $photoName)) {
            return null;
        }

        $baseUrl = rtrim((string) config('services.google_places.base_url', 'https://places.googleapis.com/v1'), '/');
        $timeout = max(3, (int) config('services.google_places.timeout', 8));
        $width = max(200, min(1200, $maxWidthPx));

        try {
            $response = Http::timeout($timeout)
                ->withHeaders([
                    'X-Goog-Api-Key' => (string) config('services.google_places.api_key'),
                ])
                ->get("{$baseUrl}/{$photoName}/media", [
                    'maxWidthPx' => $width,
                ]);

            if (! $response->successful()) {
                return null;
            }

            return [
                'body' => $response->body(),
                'content_type' => $response->header('Content-Type') ?: 'image/jpeg',
            ];
        } catch (\Throwable $e) {
            Log::warning('Google Places photo media fetch failed.', [
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $place
     * @return array<string, mixed>|null
     */
    private function normalizePlace(array $place): ?array
    {
        $id = (string) ($place['id'] ?? '');
        $name = (string) data_get($place, 'displayName.text', '');
        $lat = data_get($place, 'location.latitude');
        $lng = data_get($place, 'location.longitude');

        if ($id === '' || $name === '' || $lat === null || $lng === null) {
            return null;
        }

        $photos = [];
        foreach (array_slice((array) ($place['photos'] ?? []), 0, 4) as $photo) {
            $photoName = (string) ($photo['name'] ?? '');
            if ($photoName === '') {
                continue;
            }

            $attributions = [];
            foreach ((array) ($photo['authorAttributions'] ?? []) as $attr) {
                $displayName = (string) ($attr['displayName'] ?? '');
                if ($displayName !== '') {
                    $attributions[] = [
                        'name' => $displayName,
                        'uri' => (string) ($attr['uri'] ?? ''),
                    ];
                }
            }

            $photos[] = [
                'resource' => $photoName,
                'proxy_url' => route('maps.place_photo', ['name' => $photoName]),
                'attributions' => $attributions,
                'source' => 'Google Maps Contributors',
            ];
        }

        return [
            'provider' => 'google_places',
            'provider_place_id' => $id,
            'name' => $name,
            'formatted_address' => (string) ($place['formattedAddress'] ?? ''),
            'lat' => (float) $lat,
            'lng' => (float) $lng,
            'phone' => $place['nationalPhoneNumber'] ?? null,
            'website_uri' => $place['websiteUri'] ?? null,
            'google_maps_uri' => $place['googleMapsUri'] ?? null,
            'rating' => isset($place['rating']) ? (float) $place['rating'] : null,
            'user_rating_count' => isset($place['userRatingCount']) ? (int) $place['userRatingCount'] : null,
            'open_now' => data_get($place, 'currentOpeningHours.openNow'),
            'weekday_hours' => (array) data_get($place, 'regularOpeningHours.weekdayDescriptions', []),
            'photos' => $photos,
            'last_fetched_at' => now()->toIso8601String(),
        ];
    }
}
