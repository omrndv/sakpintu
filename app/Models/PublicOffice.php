<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PublicOffice extends Model
{
    public const CACHE_KEY_ACTIVE = 'sakpintu:public_offices:active:v2';

    protected static function booted(): void
    {
        static::saved(static fn () => static::clearCache());
        static::deleted(static fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_ACTIVE);
        Cache::forget('sakpintu:home:stats');
    }

    /**
     * @return Collection<int, self>
     */
    public static function cachedActive(): Collection
    {
        $rows = Cache::remember(
            self::CACHE_KEY_ACTIVE,
            600,
            static fn (): array => static::query()
                ->where('is_active', true)
                ->orderBy('city')
                ->orderBy('name')
                ->toBase()
                ->get()
                ->map(static fn (object $row): array => (array) $row)
                ->all()
        );

        return static::hydrate($rows);
    }
    protected $fillable = [
        'name',
        'slug',
        'type',
        'category_label',
        'city',
        'address',
        'latitude',
        'longitude',
        'opening_hours',
        'phone',
        'website_uri',
        'provider_place_id',
        'data_source',
        'verification_status',
        'source_uri',
        'photo_url',
        'photo_source',
        'photo_attribution',
        'photo_license',
        'photo_source_url',
        'verified_at',
        'services',
        'clean_rate',
        'reports_count',
        'pungli_note',
        'is_active',
        'manual_score_reason',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'latitude' => 'float',
            'longitude' => 'float',
            'clean_rate' => 'integer',
            'reports_count' => 'integer',
            'is_active' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * 4-level Radar Pungli classification:
     * green  (90-100): Aman (Terverifikasi)
     * yellow (70-89):  Waspada
     * red    (40-69):  Ada Laporan
     * black  (0-39):   Berisiko Tinggi
     */
    public function getRadarLevelAttribute(): string
    {
        if ($this->clean_rate >= 90) {
            return 'green';
        }
        if ($this->clean_rate >= 70) {
            return 'yellow';
        }
        if ($this->clean_rate >= 40) {
            return 'red';
        }

        return 'black';
    }

    public function getRadarLabelAttribute(): string
    {
        if ($this->reports_count <= 0) {
            return 'Belum Ada Laporan Terverifikasi';
        }

        return match ($this->radar_level) {
            'green' => 'Hijau · Aman',
            'yellow' => 'Kuning · Waspada',
            'red' => 'Merah · Ada Laporan',
            'black' => 'Hitam · Berisiko Tinggi',
        };
    }

    public function getIntegrityShortLabelAttribute(): string
    {
        if ($this->reports_count <= 0) {
            return 'Belum Cukup Data';
        }

        return match ($this->radar_level) {
            'green' => 'Aman',
            'yellow' => 'Waspada',
            'red' => 'Ada Laporan',
            'black' => 'Berisiko Tinggi',
        };
    }

    public function getSourceLabelAttribute(): string
    {
        return match ($this->data_source ?? 'curated_demo') {
            'official' => 'Sumber Resmi Instansi',
            'google_places' => 'Google Places (Live)',
            'osm' => 'OpenStreetMap',
            'community' => 'Kontribusi Komunitas (Moderasi)',
            default => 'Data Terkurasi SAKPINTU (Simulasi)',
        };
    }

    public function getVerificationLabelAttribute(): string
    {
        return match ($this->verification_status ?? 'verified_curated') {
            'verified_official' => 'Terverifikasi Sumber Resmi',
            'verified_curated' => 'Terverifikasi Kurasi Tim',
            'google_places' => 'Data Google Places',
            'unverified' => 'Belum Diverifikasi',
            default => 'Perlu Konfirmasi',
        };
    }

    public function defaultSourceUri(): string
    {
        if (! empty($this->source_uri)) {
            return $this->source_uri;
        }
        if (! empty($this->website_uri)) {
            return $this->website_uri;
        }

        return match ($this->type) {
            'dukcapil' => 'https://dukcapil.kemendagri.go.id/',
            'satpas', 'klinik_sim' => 'https://korlantas.polri.go.id/',
            'polsek' => 'https://polri.go.id/',
            'imigrasi' => 'https://www.imigrasi.go.id/',
            'mpp' => 'https://mpp.menpan.go.id/',
            default => 'https://www.lapor.go.id/',
        };
    }

    public function resolveLocalRealPhotoPath(): ?string
    {
        foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
            $rel = "/images/offices/real/{$this->slug}.{$ext}";
            if (is_file(public_path(ltrim($rel, '/')))) {
                return $rel;
            }
        }

        return null;
    }

    public function toMapPayload(?float $distanceKm = null, string $distanceBasis = 'city_center'): array
    {
        $verifiedAt = $this->verified_at ?? $this->updated_at ?? now();
        $googleMapsQuery = rawurlencode($this->name.', '.$this->address);
        $googleEmbedQuery = rawurlencode($this->name.', '.$this->city);

        $photoUrl = $this->photo_url;
        $photoSource = $this->photo_source;
        $photoAttribution = $this->photo_attribution;

        if (empty($photoUrl)) {
            $localReal = $this->resolveLocalRealPhotoPath();
            if ($localReal !== null) {
                $photoUrl = $localReal;
                $photoSource = 'local_real';
                $photoAttribution = 'Foto asli lokasi gedung '.$this->name.' (SAKPINTU)';
            }
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'category_label' => $this->category_label,
            'city' => $this->city,
            'address' => $this->address,
            'lat' => (float) $this->latitude,
            'lng' => (float) $this->longitude,
            'opening_hours' => $this->opening_hours,
            'phone' => $this->phone,
            'website_uri' => $this->website_uri,
            'provider_place_id' => $this->provider_place_id,
            'data_source' => $this->data_source ?? 'curated_demo',
            'source_label' => $this->source_label,
            'verification_status' => $this->verification_status ?? 'verified_curated',
            'verification_label' => $this->verification_label,
            'source_uri' => $this->defaultSourceUri(),
            'verified_at' => $verifiedAt->toIso8601String(),
            'verified_at_label' => $verifiedAt->locale('id')->translatedFormat('d M Y'),
            'services' => $this->services ?? [],
            'clean_rate' => $this->clean_rate,
            'reports_count' => $this->reports_count,
            'radar_level' => $this->radar_level,
            'radar_label' => $this->radar_label,
            'integrity_short_label' => $this->integrity_short_label,
            'has_sufficient_data' => $this->reports_count > 0,
            'pungli_note' => $this->pungli_note,
            'distance_km' => $distanceKm !== null ? round($distanceKm, 2) : null,
            'distance_basis' => $distanceBasis,
            'google_maps_url' => "https://www.google.com/maps/search/?api=1&query={$googleMapsQuery}",
            'street_view_url' => sprintf('https://www.google.com/maps/@?api=1&map_action=pano&viewpoint=%.7F,%.7F&fov=90', (float) $this->latitude, (float) $this->longitude),
            'google_maps_embed_url' => sprintf('https://maps.google.com/maps?q=%s&ll=%.7F,%.7F&t=k&z=18&ie=UTF8&iwloc=B&output=embed', $googleEmbedQuery, (float) $this->latitude, (float) $this->longitude),
            'photo_url' => $photoUrl,
            'photo_status' => $photoSource ?: 'illustrative_local',
            'photo_attribution' => $photoAttribution ?: 'Ilustrasi gedung kategori instansi · Klik Street View 360° untuk tampilan asli lokasi kantor',
            'photo_license' => $this->photo_license,
            'photo_source_url' => $this->photo_source_url,
        ];
    }
}
