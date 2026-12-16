<?php

namespace App\Models;

use App\Enums\UserRole;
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
        return $this->role === UserRole::SuperAdmin->value;
    }

    public function isCs(): bool
    {
        return $this->role === UserRole::Cs->value;
    }

    public function isAgency(): bool
    {
        return $this->role === UserRole::Agency->value;
    }

    public function isCitizen(): bool
    {
        return $this->role === UserRole::Citizen->value || $this->role === null || $this->role === '';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, UserRole::staffValues(), true);
    }

    public function getRoleLabelAttribute(): string
    {
        $enum = UserRole::tryFrom((string) $this->role) ?? UserRole::Citizen;

        return $enum->label($this->agency_name);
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
