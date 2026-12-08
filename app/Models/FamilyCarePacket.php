<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FamilyCarePacket extends Model
{
    public const ALLOWED_LANGUAGES = ['jv', 'su', 'id'];

    protected $fillable = [
        'token',
        'user_id',
        'creator_name',
        'recipient_name',
        'service_title',
        'office_name',
        'office_address',
        'office_lat',
        'office_lng',
        'fee_label',
        'legal_basis',
        'language',
        'checklist_items',
        'family_phone',
        'notes',
        'last_ping_status',
        'last_ping_at',
    ];

    protected function casts(): array
    {
        return [
            'office_lat' => 'float',
            'office_lng' => 'float',
            'checklist_items' => 'array',
            'last_ping_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Build natural elderly-friendly spoken scripts in Bahasa Jawa Krama, Sunda Halus, and Indonesia.
     *
     * @return array<string, array{label: string, short: string, greeting: string, detail: string, speech: string}>
     */
    public function regionalScripts(): array
    {
        $recipient = trim($this->recipient_name ?: 'Bapak / Ibu');
        $service = trim($this->service_title);
        $office = trim($this->office_name);
        $fee = trim($this->fee_label ?: 'GRATIS Rp 0');
        $docsCount = count($this->checklist_items ?? []);
        $docsPhraseId = $docsCount > 0 ? "{$docsCount} berkas utama sudah disiapkan di map Anda." : 'Pastikan berkas utama sudah dibawa.';

        $jvGreeting = "Sugeng rawuh {$recipient}. Mangke teng {$office} kangge ngurus {$service} nggih.";
        $jvDetail = "Biaya resminipun {$fee}. Ampun mbayar tambahan teng njawi loket resmi, lan monggo tedahaken kartu ijo punika dateng petugas loket.";

        $suGreeting = "Wilujeng sumping {$recipient}. Engke di {$office} kanggo ngurus {$service} nya.";
        $suDetail = "Biaya resmina {$fee}. Teu kedah mayar tambahan di luar loket resmi, mangga tunjukkeun kartu hejo ieu ka petugas loket.";

        $idGreeting = "Halo {$recipient}. Nanti di {$office} langsung menuju loket resmi untuk urusan {$service} ya.";
        $idDetail = "{$docsPhraseId} Biaya resminya {$fee}. Jangan membayar tambahan di luar loket resmi, dan tunjukkan kartu besar ini kepada petugas.";

        return [
            'jv' => [
                'label' => 'Bahasa Jawa Krama',
                'short' => 'Jawa',
                'greeting' => $jvGreeting,
                'detail' => $jvDetail,
                'speech' => "{$jvGreeting} {$jvDetail}",
            ],
            'su' => [
                'label' => 'Bahasa Sunda Halus',
                'short' => 'Sunda',
                'greeting' => $suGreeting,
                'detail' => $suDetail,
                'speech' => "{$suGreeting} {$suDetail}",
            ],
            'id' => [
                'label' => 'Bahasa Indonesia Ramah',
                'short' => 'Indonesia',
                'greeting' => $idGreeting,
                'detail' => $idDetail,
                'speech' => "{$idGreeting} {$idDetail}",
            ],
        ];
    }
}
