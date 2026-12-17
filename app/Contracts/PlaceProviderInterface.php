<?php

namespace App\Contracts;

interface PlaceProviderInterface
{
    public function providerName(): string;

    public function isConfigured(): bool;

    /**
     * Search candidate public service places using natural query and location bias.
     *
     * @return array<int, array<string, mixed>>
     */
    public function searchText(string $query, ?float $lat = null, ?float $lng = null, int $maxResults = 6): array;

    /**
     * Fetch fresh place details for a given provider place ID.
     *
     * @return array<string, mixed>|null
     */
    public function getPlaceDetails(string $placeId): ?array;

    /**
     * Stream fresh photo binary & content-type for a photo resource name without long-term storage.
     *
     * @return array{body: string, content_type: string}|null
     */
    public function fetchPhotoMedia(string $photoName, int $maxWidthPx = 800): ?array;
}
