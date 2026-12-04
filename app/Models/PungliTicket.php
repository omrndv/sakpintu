<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PungliTicket extends Model
{
    protected $fillable = [
        'ticket_code',
        'user_id',
        'reporter_name',
        'reporter_contact',
        'civic_service_id',
        'public_office_id',
        'office_name',
        'city',
        'official_fee',
        'amount_asked',
        'pungli_delta',
        'chronology',
        'evidence_path',
        'status',
        'target_agency_type',
        'handled_by_cs_id',
        'handled_by_agency_id',
        'cs_note',
        'agency_response',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(CivicService::class, 'civic_service_id');
    }

    public function office(): BelongsTo
    {
        return $this->belongsTo(PublicOffice::class, 'public_office_id');
    }

    public function csHandler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by_cs_id');
    }

    public function agencyHandler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by_agency_id');
    }

    /**
     * Protect citizen identity on public ticket lookups (e.g. "Budi Santoso" -> "B*** S******").
     */
    public function getMaskedReporterNameAttribute(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->reporter_name)) ?: [];
        $masked = array_map(function (string $w) {
            $len = mb_strlen($w);
            if ($len <= 1) {
                return '*';
            }

            return mb_substr($w, 0, 1).str_repeat('*', min(5, $len - 1));
        }, $words);

        return implode(' ', $masked) ?: 'Warga Anonim';
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'submitted' => 'Menunggu Verifikasi CS',
            'verified_cs' => 'Terverifikasi CS',
            'assigned_agency' => 'Diteruskan ke Instansi',
            'in_progress' => 'Sedang Ditindaklanjuti',
            'resolved' => 'Selesai Ditangani',
            'rejected' => 'Ditolak / Data Kurang',
            default => ucfirst($this->status),
        };
    }

    public function getStatusStepAttribute(): int
    {
        return match ($this->status) {
            'submitted' => 1,
            'verified_cs' => 2,
            'assigned_agency' => 3,
            'in_progress' => 4,
            'resolved' => 5,
            default => 1,
        };
    }

    public function getAgencyLabelAttribute(): string
    {
        return match ($this->target_agency_type) {
            'polisi' => 'Kepolisian / Propam',
            'pemda' => 'Pemda / Disdukcapil',
            'imigrasi' => 'Ditjen Imigrasi',
            'ombudsman' => 'Ombudsman RI',
            default => 'Belum Ditentukan',
        };
    }
}
