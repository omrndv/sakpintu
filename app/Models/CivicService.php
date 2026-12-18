<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class CivicService extends Model
{
    public const CACHE_KEY_ORDERED = 'sakpintu:civic_services:ordered:v2';

    protected static function booted(): void
    {
        static::saved(static fn () => static::clearCache());
        static::deleted(static fn () => static::clearCache());
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY_ORDERED);
        Cache::forget('sakpintu:home:stats');
    }

    /**
     * @return Collection<int, self>
     */
    public static function cachedOrdered(): Collection
    {
        $rows = Cache::remember(
            self::CACHE_KEY_ORDERED,
            600,
            static fn (): array => static::query()
                ->orderBy('priority_order')
                ->toBase()
                ->get()
                ->map(static fn (object $row): array => (array) $row)
                ->all()
        );

        return static::hydrate($rows);
    }
    protected $fillable = [
        'slug',
        'name',
        'short_name',
        'category',
        'agency',
        'official_fee',
        'fee_note',
        'legal_basis',
        'sla_estimate',
        'official_portal_name',
        'official_portal_url',
        'keywords',
        'prerequisites',
        'requirements',
        'steps',
        'anti_pungli_tip',
        'default_letter_template',
        'priority_order',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'keywords' => 'array',
            'prerequisites' => 'array',
            'requirements' => 'array',
            'steps' => 'array',
            'verified_at' => 'date',
        ];
    }

    public function reports(): HasMany
    {
        return $this->hasMany(TransparencyReport::class);
    }

    public function suggestions(): HasMany
    {
        return $this->hasMany(RuleSuggestion::class);
    }

    public function getFormattedFeeAttribute(): string
    {
        if ($this->official_fee === 0) {
            return 'Rp 0 (Gratis)';
        }

        return 'Rp '.number_format($this->official_fee, 0, ',', '.');
    }
}
