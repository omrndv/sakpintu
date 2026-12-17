<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\CivicService;
use App\Models\PublicOffice;
use App\Models\PungliTicket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class Phase3PortalSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed 5 Multi-Role Accounts (explicit forceFill because role/agency are excluded from $fillable)
        $seedUser = function (string $email, array $attributes): User {
            $user = User::firstOrNew(['email' => $email]);
            $user->forceFill($attributes)->save();

            return $user;
        };

        $citizen = $seedUser('warga@sakpintu.id', [
            'name' => 'Budi Santoso',
            'password' => Hash::make('password'),
            'role' => UserRole::Citizen->value,
            'agency_type' => null,
            'agency_name' => null,
        ]);

        $cs = $seedUser('cs@sakpintu.id', [
            'name' => 'Rina Pratiwi (CS)',
            'password' => Hash::make('password'),
            'role' => UserRole::Cs->value,
            'agency_type' => null,
            'agency_name' => 'Tim CS & Verifikasi SAKPINTU',
        ]);

        $polisi = $seedUser('polisi@sakpintu.id', [
            'name' => 'AKP Hendra (Propam)',
            'password' => Hash::make('password'),
            'role' => UserRole::Agency->value,
            'agency_type' => 'polisi',
            'agency_name' => 'Kepolisian / Propam',
        ]);

        $pemda = $seedUser('pemda@sakpintu.id', [
            'name' => 'Dina Lestari (Inspektorat)',
            'password' => Hash::make('password'),
            'role' => UserRole::Agency->value,
            'agency_type' => 'pemda',
            'agency_name' => 'Pemda / Disdukcapil',
        ]);

        $seedUser('admin@sakpintu.id', [
            'name' => 'Super Admin SAKPINTU',
            'password' => Hash::make('password'),
            'role' => UserRole::SuperAdmin->value,
            'agency_type' => null,
            'agency_name' => 'Administrator Sistem',
        ]);

        // 2. Seed Realistic Pungli Tickets across stages
        $ktpService = CivicService::where('slug', 'ktp-hilang')->first();
        $stplkService = CivicService::where('slug', 'surat-kehilangan-polisi')->first() ?? $ktpService;
        $stnkService = CivicService::where('slug', 'stnk-hilang')->first() ?? CivicService::first();
        $polsekOffice = PublicOffice::where('slug', 'polsek-tembalang-semarang')->first();
        $samsatOffice = PublicOffice::where('slug', 'samsat-semarang-2')->first();
        $dukcapilOffice = PublicOffice::where('slug', 'disdukcapil-kota-semarang')->first();

        $tickets = [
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
                'status' => 'assigned_agency',
                'target_agency_type' => 'polisi',
                'handled_by_cs_id' => $cs->id,
                'cs_note' => 'Laporan terverifikasi valid. Diteruskan ke unit Propam Kepolisian untuk klarifikasi loket SPKT.',
                'agency_response' => null,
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
                'status' => 'resolved',
                'target_agency_type' => 'pemda',
                'handled_by_cs_id' => $cs->id,
                'handled_by_agency_id' => $pemda->id,
                'cs_note' => 'Diverifikasi dan diteruskan ke Inspektorat Pemda / Disdukcapil.',
                'agency_response' => 'Tim pengawas Disdukcapil telah menertibkan calo di area ruang tunggu dan memastikan cetak e-KTP pelapor diproses gratis Rp 0.',
            ],
            [
                'ticket_code' => 'SKP-2026-0103',
                'user_id' => $citizen->id,
                'reporter_name' => 'Siti Aminah',
                'reporter_contact' => '0856-9090-1122',
                'civic_service_id' => $stnkService?->id,
                'public_office_id' => $samsatOffice?->id,
                'office_name' => $samsatOffice?->name ?? 'Samsat Semarang II',
                'city' => 'Semarang',
                'official_fee' => 100000,
                'amount_asked' => 275000,
                'pungli_delta' => 175000,
                'chronology' => 'Diminta biaya tambahan gesek rangka dan map berkas tidak resmi sebesar Rp 175.000 di luar tarif resmi PNBP.',
                'status' => 'submitted',
                'target_agency_type' => null,
                'handled_by_cs_id' => null,
                'cs_note' => null,
                'agency_response' => null,
            ],
        ];

        foreach ($tickets as $t) {
            PungliTicket::updateOrCreate(['ticket_code' => $t['ticket_code']], $t);
        }

        // 3. Seed 1 incoming waiting_cs Live Chat session so CS Portal shows live queue immediately
        $session = ChatSession::firstOrCreate(
            ['session_token' => 'demo-queue-session-01'],
            [
                'user_id' => $citizen->id,
                'visitor_name' => 'Andi Pratama (Warga)',
                'status' => 'waiting_cs',
                'last_message_at' => now()->subMinutes(2),
            ]
        );

        if ($session->messages()->count() === 0) {
            ChatMessage::create([
                'chat_session_id' => $session->id,
                'sender_type' => 'bot',
                'sender_name' => 'Asisten AI SAKPINTU',
                'body' => 'Halo! Saya Asisten AI SAKPINTU. Ada yang bisa saya bantu soal syarat dokumen, peta instansi, atau laporan pungli?',
            ]);
            ChatMessage::create([
                'chat_session_id' => $session->id,
                'sender_type' => 'user',
                'sender_name' => 'Andi Pratama (Warga)',
                'body' => 'Halo kak, saya baru saja diminta biaya Rp 150.000 waktu urus e-KTP hilang, saya mau konsultasi dengan CS langsung untuk cara lapornya.',
            ]);
            ChatMessage::create([
                'chat_session_id' => $session->id,
                'sender_type' => 'system',
                'sender_name' => 'Sistem',
                'body' => 'Warga meminta terhubung dengan Agen CS manusia. Menunggu CS mengambil percakapan...',
            ]);
        }
    }
}
