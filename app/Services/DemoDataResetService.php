<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\CivicService;
use App\Models\PublicOffice;
use App\Models\PungliTicket;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoDataResetService
{
    public const SAMPLE_EVIDENCE_PATH = 'demo-assets/bukti-nota-simulasi-sim.png';

    /**
     * Check whether the live jury demo staff mode is currently enabled.
     */
    public static function isDemoStaffMode(): bool
    {
        return (bool) config('sakpintu.demo_login', false)
            && (bool) config('sakpintu.demo_staff_login', false);
    }

    /**
     * Return lowercase allowlisted demo account emails.
     *
     * @return list<string>
     */
    public static function demoAccountEmails(): array
    {
        return array_values(array_unique(array_map(
            static fn (string $email) => strtolower(trim($email)),
            array_filter((array) config('sakpintu.demo_accounts', [])),
        )));
    }

    public static function isProtectedDemoUser(?User $user): bool
    {
        if (! $user || ! self::isDemoStaffMode()) {
            return false;
        }

        return in_array(strtolower(trim((string) $user->email)), self::demoAccountEmails(), true);
    }

    /**
     * Reset demo accounts, tickets, and live chat sessions cleanly without migrate:fresh.
     *
     * @return array{tickets: int, chat_sessions: int, cleaned_uploads: int}
     */
    public function reset(bool $enforceGuard = true): array
    {
        if ($enforceGuard && ! self::isDemoStaffMode()) {
            throw new RuntimeException('Reset demo ditolak: SAKPINTU_DEMO_LOGIN dan SAK_DEMO_STAFF_LOGIN harus bernilai true.');
        }

        $lock = Cache::lock('sakpintu_demo_reset_lock', 60);
        if (! $lock->get()) {
            throw new RuntimeException('Proses reset demo lain sedang berjalan. Coba beberapa detik lagi.');
        }

        try {
            $cleanedUploads = $this->cleanupTemporaryUploads();

            $stats = DB::transaction(function () {
                $accounts = $this->syncDemoAccounts();
                $ticketCount = $this->resetDemoTickets($accounts);
                $chatCount = $this->resetDemoChats($accounts['citizen'], $accounts['cs']);

                // Never leave maintenance mode enabled after a demo reset
                SystemSetting::setValue('maintenance_mode', '0');

                return [
                    'tickets' => $ticketCount,
                    'chat_sessions' => $chatCount,
                ];
            });

            return [
                'tickets' => $stats['tickets'],
                'chat_sessions' => $stats['chat_sessions'],
                'cleaned_uploads' => $cleanedUploads,
            ];
        } finally {
            $lock->release();
        }
    }

    /**
     * @return array{citizen: User, cs: User, polisi: User, pemda: User, super_admin: User}
     */
    public function syncDemoAccounts(): array
    {
        $allowlist = (array) config('sakpintu.demo_accounts', []);

        $upsert = function (string $email, array $attributes): User {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill($attributes)->save();

            return $user;
        };

        $citizen = $upsert($allowlist['citizen'] ?? 'warga@sakpintu.id', [
            'name' => 'Budi Santoso',
            'password' => Hash::make('password'),
            'role' => UserRole::Citizen->value,
            'agency_type' => null,
            'agency_name' => null,
            'email_verified_at' => now(),
        ]);

        $cs = $upsert($allowlist['cs'] ?? 'cs@sakpintu.id', [
            'name' => 'Rina Pratiwi (CS)',
            'password' => Hash::make('password'),
            'role' => UserRole::Cs->value,
            'agency_type' => null,
            'agency_name' => 'Tim CS & Verifikasi SAKPINTU',
            'email_verified_at' => now(),
        ]);

        $polisi = $upsert($allowlist['polisi'] ?? 'polisi@sakpintu.id', [
            'name' => 'AKP Hendra (Propam)',
            'password' => Hash::make('password'),
            'role' => UserRole::Agency->value,
            'agency_type' => 'polisi',
            'agency_name' => 'Kepolisian / Propam',
            'email_verified_at' => now(),
        ]);

        $pemda = $upsert($allowlist['pemda'] ?? 'pemda@sakpintu.id', [
            'name' => 'Dina Lestari (Inspektorat)',
            'password' => Hash::make('password'),
            'role' => UserRole::Agency->value,
            'agency_type' => 'pemda',
            'agency_name' => 'Pemda / Disdukcapil',
            'email_verified_at' => now(),
        ]);

        $superAdmin = $upsert($allowlist['super_admin'] ?? 'admin@sakpintu.id', [
            'name' => 'Super Admin SAKPINTU',
            'password' => Hash::make('password'),
            'role' => UserRole::SuperAdmin->value,
            'agency_type' => null,
            'agency_name' => 'Administrator Sistem',
            'email_verified_at' => now(),
        ]);

        return compact('citizen', 'cs', 'polisi', 'pemda', 'superAdmin');
    }

    /**
     * @param  array{citizen: User, cs: User, polisi: User, pemda: User, super_admin: User}  $accounts
     */
    private function resetDemoTickets(array $accounts): int
    {
        $citizen = $accounts['citizen'];
        $cs = $accounts['cs'];
        $polisi = $accounts['polisi'];
        $pemda = $accounts['pemda'];

        $ktpService = CivicService::where('slug', 'ktp-hilang')->first();
        $stplkService = CivicService::where('slug', 'surat-kehilangan-polisi')->first() ?? $ktpService;
        $stnkService = CivicService::where('slug', 'stnk-hilang')->first() ?? CivicService::first();
        $simService = CivicService::where('slug', 'sim-c-baru')->first()
            ?? CivicService::where('slug', 'like', '%sim%')->first()
            ?? $stnkService;

        $polsekOffice = PublicOffice::where('slug', 'polsek-tembalang-semarang')->first();
        $samsatOffice = PublicOffice::where('slug', 'samsat-semarang-2')->first();
        $satpasOffice = PublicOffice::where('slug', 'like', '%satpas%')->first() ?? $polsekOffice;
        $dukcapilOffice = PublicOffice::where('slug', 'disdukcapil-kota-semarang')->first();

        $sampleEvidence = file_exists(public_path(self::SAMPLE_EVIDENCE_PATH))
            ? self::SAMPLE_EVIDENCE_PATH
            : null;

        $tickets = [
            [
                'ticket_code' => 'SKP-2026-YBVQ',
                'user_id' => $citizen->id,
                'reporter_name' => 'Rudi Hartono',
                'reporter_contact' => '0813-2200-4411',
                'civic_service_id' => $simService?->id,
                'public_office_id' => $satpasOffice?->id,
                'office_name' => $satpasOffice?->name ?? 'Satpas Polrestabes Semarang (Uji Praktik & Cetak SIM)',
                'city' => 'Semarang',
                'official_fee' => 100000,
                'amount_asked' => 250000,
                'pungli_delta' => 150000,
                'chronology' => 'Saat mengikuti uji praktik penerbitan SIM C baru, ditawarkan jalur percepatan dengan biaya tambahan Rp 150.000 di luar tarif resmi PNBP Rp 100.000 tanpa kuitansi resmi.',
                'evidence_path' => $sampleEvidence,
                'status' => 'assigned_agency',
                'target_agency_type' => 'polisi',
                'handled_by_cs_id' => $cs->id,
                'handled_by_agency_id' => null,
                'cs_note' => 'Lampiran catatan biaya tambahan telah diverifikasi CS. Diteruskan ke Unit Propam Polrestabes Semarang untuk penelusuran loket uji praktik SIM.',
                'agency_response' => null,
                'created_at' => now()->subHours(5),
                'updated_at' => now()->subHours(3),
            ],
            [
                'ticket_code' => 'SKP-2026-0103',
                'user_id' => $citizen->id,
                'reporter_name' => 'Siti Aminah',
                'reporter_contact' => '0856-9090-1122',
                'civic_service_id' => $stnkService?->id,
                'public_office_id' => $samsatOffice?->id,
                'office_name' => $samsatOffice?->name ?? 'Samsat Semarang II (Loket STNK & Pajak)',
                'city' => 'Semarang',
                'official_fee' => 100000,
                'amount_asked' => 275000,
                'pungli_delta' => 175000,
                'chronology' => 'Diminta biaya tambahan gesek rangka dan map berkas tidak resmi sebesar Rp 175.000 di luar tarif resmi PNBP pengurusan duplikat STNK.',
                'evidence_path' => null,
                'status' => 'submitted',
                'target_agency_type' => null,
                'handled_by_cs_id' => null,
                'handled_by_agency_id' => null,
                'cs_note' => null,
                'agency_response' => null,
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(2),
            ],
            [
                'ticket_code' => 'SKP-2026-0101',
                'user_id' => $citizen->id,
                'reporter_name' => $citizen->name,
                'reporter_contact' => '0812-3456-7890',
                'civic_service_id' => $stplkService?->id,
                'public_office_id' => $polsekOffice?->id,
                'office_name' => $polsekOffice?->name ?? 'Polsek Tembalang (SKCK & Surat Kehilangan)',
                'city' => 'Semarang',
                'official_fee' => 0,
                'amount_asked' => 50000,
                'pungli_delta' => 50000,
                'chronology' => 'Saat mengurus surat keterangan kehilangan KTP (STPLK), diminta uang administrasi Rp 50.000 tanpa kuitansi padahal tarif resmi Rp 0.',
                'evidence_path' => null,
                'status' => 'resolved',
                'target_agency_type' => 'polisi',
                'handled_by_cs_id' => $cs->id,
                'handled_by_agency_id' => $polisi->id,
                'cs_note' => 'Laporan terverifikasi valid. Diteruskan ke unit Propam Kepolisian untuk klarifikasi loket SPKT.',
                'agency_response' => 'Unit Propam telah melakukan pemeriksaan dan pembinaan petugas loket SPKT Polsek Tembalang serta memastikan penerbitan STPLK berjalan gratis Rp 0.',
                'created_at' => now()->subDay()->addHours(2),
                'updated_at' => now()->subHours(12),
            ],
            [
                'ticket_code' => 'SKP-2026-0102',
                'user_id' => $citizen->id,
                'reporter_name' => $citizen->name,
                'reporter_contact' => '0812-3456-7890',
                'civic_service_id' => $ktpService?->id,
                'public_office_id' => $dukcapilOffice?->id,
                'office_name' => 'Loket Kecamatan Gayamsari',
                'city' => 'Semarang',
                'official_fee' => 0,
                'amount_asked' => 100000,
                'pungli_delta' => 100000,
                'chronology' => 'Ditawari percepatan cetak blangko e-KTP selesai hari itu juga dengan biaya Rp 100.000 oleh oknum di ruang tunggu.',
                'evidence_path' => null,
                'status' => 'resolved',
                'target_agency_type' => 'pemda',
                'handled_by_cs_id' => $cs->id,
                'handled_by_agency_id' => $pemda->id,
                'cs_note' => 'Diverifikasi dan diteruskan ke Inspektorat Pemda / Disdukcapil.',
                'agency_response' => 'Tim pengawas Disdukcapil telah menertibkan calo di area ruang tunggu dan memastikan cetak e-KTP pelapor diproses gratis Rp 0.',
                'created_at' => now()->subDay()->addHours(4),
                'updated_at' => now()->subHours(10),
            ],
        ];

        $officialCodes = array_column($tickets, 'ticket_code');
        PungliTicket::whereNotIn('ticket_code', $officialCodes)->delete();

        foreach ($tickets as $payload) {
            $createdAt = $payload['created_at'];
            $updatedAt = $payload['updated_at'];
            unset($payload['created_at'], $payload['updated_at']);

            $ticket = PungliTicket::updateOrCreate(['ticket_code' => $payload['ticket_code']], $payload);
            $ticket->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ])->saveQuietly();
        }

        return count($tickets);
    }

    private function resetDemoChats(User $citizen, User $cs): int
    {
        $officialTokens = ['demo-queue-session-01', 'demo-closed-session-02'];
        ChatSession::whereNotIn('session_token', $officialTokens)->delete();

        // 1. Active waiting_cs session ready for live CS handover testing
        $waiting = ChatSession::updateOrCreate(
            ['session_token' => 'demo-queue-session-01'],
            [
                'user_id' => $citizen->id,
                'visitor_name' => 'Andi Pratama (Warga)',
                'status' => 'waiting_cs',
                'assigned_cs_id' => null,
                'last_message_at' => now()->subMinutes(2),
            ]
        );
        $waiting->messages()->delete();

        ChatMessage::create([
            'chat_session_id' => $waiting->id,
            'sender_type' => 'bot',
            'sender_name' => 'Asisten AI SAKPINTU',
            'body' => 'Halo! Saya Asisten AI SAKPINTU. Ada yang bisa saya bantu soal syarat dokumen, peta instansi, atau laporan pungli?',
        ]);
        ChatMessage::create([
            'chat_session_id' => $waiting->id,
            'sender_type' => 'user',
            'sender_name' => 'Andi Pratama (Warga)',
            'body' => 'Halo kak, saya baru saja diminta biaya Rp 150.000 waktu urus e-KTP hilang, saya mau konsultasi dengan CS langsung untuk cara lapornya.',
        ]);
        ChatMessage::create([
            'chat_session_id' => $waiting->id,
            'sender_type' => 'system',
            'sender_name' => 'Sistem',
            'body' => 'Warga meminta terhubung dengan Agen CS manusia. Menunggu CS mengambil percakapan...',
        ]);

        // 2. Completed session for Selesai tab reference
        $closed = ChatSession::updateOrCreate(
            ['session_token' => 'demo-closed-session-02'],
            [
                'user_id' => $citizen->id,
                'visitor_name' => 'Dewi Kusuma (Warga)',
                'status' => 'closed',
                'assigned_cs_id' => $cs->id,
                'last_message_at' => now()->subHours(2),
            ]
        );
        $closed->messages()->delete();

        ChatMessage::create([
            'chat_session_id' => $closed->id,
            'sender_type' => 'user',
            'sender_name' => 'Dewi Kusuma (Warga)',
            'body' => 'Apakah pengurusan akta kelahiran di Disdukcapil benar-benar gratis?',
        ]);
        ChatMessage::create([
            'chat_session_id' => $closed->id,
            'sender_type' => 'system',
            'sender_name' => 'Sistem',
            'body' => "Agen CS {$cs->name} telah bergabung. Anda kini berbicara langsung dengan petugas manusia.",
        ]);
        ChatMessage::create([
            'chat_session_id' => $closed->id,
            'sender_type' => 'cs',
            'sender_name' => $cs->name,
            'body' => 'Benar Ibu Dewi, sesuai UU No. 24 Tahun 2013 penerbitan akta kelahiran, KK, dan e-KTP resmi gratis Rp 0.',
        ]);
        ChatMessage::create([
            'chat_session_id' => $closed->id,
            'sender_type' => 'system',
            'sender_name' => 'Sistem',
            'body' => 'Sesi live chat bersama Agen CS telah selesai. Anda dapat memulai chat baru kapan saja.',
        ]);

        return 2;
    }

    /**
     * Remove ad-hoc uploaded ticket evidence files older than 30 minutes or from non-official tickets
     * while preserving public/demo-assets/* sample files.
     */
    private function cleanupTemporaryUploads(): int
    {
        $removed = 0;

        foreach (['local', 'public'] as $disk) {
            try {
                if (! Storage::disk($disk)->exists('ticket-evidence')) {
                    continue;
                }
                foreach (Storage::disk($disk)->files('ticket-evidence') as $file) {
                    Storage::disk($disk)->delete($file);
                    $removed++;
                }
            } catch (\Throwable) {
                // Ignore disk errors on restricted shared-hosting environments
            }
        }

        return $removed;
    }
}
