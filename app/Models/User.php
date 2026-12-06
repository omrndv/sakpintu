<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'agency_type',
        'agency_name',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isCs(): bool
    {
        return $this->role === 'cs';
    }

    public function isAgency(): bool
    {
        return $this->role === 'agency';
    }

    public function isCitizen(): bool
    {
        return in_array($this->role, ['citizen', 'warga', '', null], true);
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['super_admin', 'cs', 'agency'], true);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'super_admin' => 'Super Admin',
            'cs' => 'CS / Moderator',
            'agency' => $this->agency_name ?: 'Instansi Pengawas',
            default => 'Warga',
        };
    }

    public function pungliTickets(): HasMany
    {
        return $this->hasMany(PungliTicket::class);
    }

    public function chatSessions(): HasMany
    {
        return $this->hasMany(ChatSession::class);
    }
}
