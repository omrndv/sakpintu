<?php

namespace App\Console\Commands;

use App\Models\PublicOffice;
use App\Services\GooglePlacesService;
use Illuminate\Console\Command;

class SyncGooglePlaceIdsCommand extends Command
{
    protected $signature = 'sakpintu:sync-place-ids {--city= : Batasi sinkronisasi untuk kota tertentu} {--force : Perbarui ulang meski provider_place_id sudah terisi}';

    protected $description = 'Cocokkan dan simpan Google Maps place_id (legal sesuai Google Maps Terms) untuk seluruh instansi publik di SAKPINTU agar foto asli Google Maps tampil otomatis.';

    public function handle(GooglePlacesService $places): int
    {
        if (! $places->isConfigured()) {
            $this->error('GOOGLE_MAPS_PLACES_ENABLED=true dan GOOGLE_MAPS_PLACES_API_KEY belum dikonfigurasi di .env.');

            return self::FAILURE;
        }

        $query = PublicOffice::query()->orderBy('city')->orderBy('name');
        if ($city = $this->option('city')) {
            $query->where('city', $city);
        }
        if (! $this->option('force')) {
            $query->whereNull('provider_place_id');
        }

        $offices = $query->get();
        if ($offices->isEmpty()) {
            $this->info('Semua instansi yang dipilih sudah memiliki provider_place_id.');

            return self::SUCCESS;
        }

        $matched = 0;
        foreach ($offices as $office) {
            $candidates = $places->searchText(
                $office->name.' '.$office->city,
                (float) $office->latitude,
                (float) $office->longitude,
                1
            );
            $placeId = $candidates[0]['provider_place_id'] ?? null;

            if ($placeId !== null) {
                $office->forceFill(['provider_place_id' => $placeId])->save();
                $matched++;
                $this->line("✓ {$office->city} - {$office->name} => {$placeId}");
            } else {
                $this->warn("✗ Tidak ditemukan kecocokan: {$office->city} - {$office->name}");
            }
        }

        $this->info("Selesai: {$matched}/{$offices->count()} instansi berhasil dipetakan ke Google Place ID.");

        return self::SUCCESS;
    }
}
