<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RuleSuggestion extends Model
{
    protected $fillable = [
        'civic_service_id',
        'city',
        'description',
        'source_url',
        'status',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(CivicService::class, 'civic_service_id');
    }
}
