<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class TransparencyReport extends Model
{
    protected static function booted(): void
    {
        static::saved(static fn () => Cache::forget('sakpintu:home:stats'));
        static::deleted(static fn () => Cache::forget('sakpintu:home:stats'));
    }
    protected $fillable = [
        'civic_service_id',
        'city',
        'office_name',
        'amount_asked',
        'official_fee_snapshot',
        'pungli_delta',
        'wait_minutes',
        'rating',
        'notes',
        'is_sample',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'is_sample' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(CivicService::class, 'civic_service_id');
    }
}
