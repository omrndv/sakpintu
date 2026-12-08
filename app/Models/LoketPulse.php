<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoketPulse extends Model
{
    public const TYPE_LANCAR = 'lancar';

    public const TYPE_PADAT = 'padat';

    public const TYPE_BLANKO_HABIS = 'blanko_habis';

    public const TYPE_SERVER_EROR = 'server_eror';

    public const TYPE_ADA_CALO = 'ada_calo';

    public const ALLOWED_TYPES = [
        self::TYPE_LANCAR,
        self::TYPE_PADAT,
        self::TYPE_BLANKO_HABIS,
        self::TYPE_SERVER_EROR,
        self::TYPE_ADA_CALO,
    ];

    protected $fillable = [
        'public_office_id',
        'user_id',
        'pulse_type',
        'wait_minutes',
        'note',
        'reporter_lat',
        'reporter_lng',
        'distance_meters',
        'gps_verified',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'wait_minutes' => 'integer',
            'reporter_lat' => 'float',
            'reporter_lng' => 'float',
            'distance_meters' => 'integer',
            'gps_verified' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(PublicOffice::class, 'public_office_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('expires_at', '>', now());
    }
}
