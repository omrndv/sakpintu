<?php

namespace App\Contracts;

interface PlaceProviderInterface
{
    public function providerName(): string;

    public function isConfigured(): bool;

    public function searchText(string $query, ?float $lat = null, ?float $lng = null, int $maxResults = 6): array;

    public function getPlaceDetails(string $placeId): ?array;

    public function fetchPhotoMedia(string $photoName, int $maxWidthPx = 800): ?array;
}
