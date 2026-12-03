<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CivicService extends Model
{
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

        return 'Rp ' . number_format($this->official_fee, 0, ',', '.');
    }
}
