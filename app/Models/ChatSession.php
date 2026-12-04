<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChatSession extends Model
{
    protected $fillable = [
        'session_token',
        'user_id',
        'visitor_name',
        'status',
        'assigned_cs_id',
        'last_message_at',
    ];

    protected function casts(): array
    {
        return [
            'last_message_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedCs(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_cs_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ChatMessage::class)->orderBy('id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'bot' => 'Asisten AI',
            'waiting_cs' => 'Menunggu Agen CS',
            'assigned_cs' => 'Terhubung ke CS',
            'closed' => 'Sesi Selesai',
            default => $this->status,
        };
    }
}
