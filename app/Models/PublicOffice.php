<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicOffice extends Model
{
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
        'services',
        'clean_rate',
        'reports_count',
        'pungli_note',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'latitude' => 'float',
            'longitude' => 'float',
            'clean_rate' => 'integer',
            'reports_count' => 'integer',
        ];
    }

    /**
     * 4-level Radar Pungli classification:
     * green  (90-100): Bersih
     * yellow (70-89):  Waspada
     * red    (40-69):  Rawan Pungli
     * black  (0-39):   Zona Kritis Pungli/Korupsi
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
        return match ($this->radar_level) {
            'green' => 'Hijau · Bersih',
            'yellow' => 'Kuning · Waspada',
            'red' => 'Merah · Rawan Pungli',
            'black' => 'Hitam · Zona Kritis Pungli',
        };
    }

    public function toMapPayload(?float $distanceKm = null): array
    {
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
            'services' => $this->services ?? [],
            'clean_rate' => $this->clean_rate,
            'reports_count' => $this->reports_count,
            'radar_level' => $this->radar_level,
            'radar_label' => $this->radar_label,
            'pungli_note' => $this->pungli_note,
            'distance_km' => $distanceKm !== null ? round($distanceKm, 2) : null,
        ];
    }
}
