<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class AdminAuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'actor_name',
        'actor_role',
        'action',
        'target_type',
        'target_id',
        'target_label',
        'summary',
        'old_values',
        'new_values',
        'reason',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'old_values' => 'array',
            'new_values' => 'array',
        ];
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'radar.override' => 'Override Skor Radar',
            'office.create' => 'Tambah Instansi',
            'office.update' => 'Edit Profil Instansi',
            'moderation.report' => 'Moderasi Laporan Anonim',
            'moderation.suggestion' => 'Moderasi Usulan Aturan',
            'service.update' => 'Pembaruan Tarif & Syarat',
            'role.update' => 'Perubahan Role Akun',
            'ticket.verify' => 'Verifikasi Tiket CS',
            'ticket.respond' => 'Tindak Lanjut Instansi',
            'settings.update' => 'Pengaturan Sistem',
            default => strtoupper(str_replace('.', ' ', $this->action)),
        };
    }

    public static function record(
        ?User $actor,
        string $action,
        string $targetLabel,
        string $summary,
        ?string $targetType = null,
        ?int $targetId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $reason = null,
    ): void {
        try {
            if (! Schema::hasTable('admin_audit_logs')) {
                return;
            }

            static::create([
                'user_id' => $actor?->id,
                'actor_name' => $actor?->name ?? 'Sistem',
                'actor_role' => $actor?->role_label ?? 'Sistem',
                'action' => $action,
                'target_type' => $targetType,
                'target_id' => $targetId,
                'target_label' => $targetLabel,
                'summary' => $summary,
                'old_values' => $oldValues,
                'new_values' => $newValues,
                'reason' => $reason,
                'ip_address' => request()?->ip(),
            ]);
        } catch (\Throwable) {
            // Never break primary admin action if audit logging encounters a transient DB issue
        }
    }
}
