<?php

namespace Database\Seeders;

use App\Models\FamilyCarePacket;
use App\Models\LoketPulse;
use App\Models\PublicOffice;
use Illuminate\Database\Seeder;

class SuperGongSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedInitialPulses();
        $this->seedDemoFamilyPacket();
    }

    private function seedInitialPulses(): void
    {
        if (LoketPulse::active()->exists()) {
            return;
        }

        $disduk = PublicOffice::where('city', 'Semarang')->where('type', 'dukcapil')->first();
        $mpp = PublicOffice::where('city', 'Semarang')->where('type', 'mpp')->first();
        $satpas = PublicOffice::where('city', 'Semarang')->where('type', 'satpas')->first();

        $expiresAt = now()->addHours(3);

        if ($disduk) {
            foreach ([12, 24, 38] as $minsAgo) {
                LoketPulse::create([
                    'public_office_id' => $disduk->id,
                    'pulse_type' => LoketPulse::TYPE_BLANKO_HABIS,
                    'wait_minutes' => 65,
                    'note' => 'Blanko e-KTP dilaporkan habis di loket verifikasi hari ini.',
                    'reporter_lat' => $disduk->latitude,
                    'reporter_lng' => $disduk->longitude,
                    'distance_meters' => 45,
                    'gps_verified' => true,
                    'expires_at' => $expiresAt,
                    'created_at' => now()->subMinutes($minsAgo),
                    'updated_at' => now()->subMinutes($minsAgo),
                ]);
            }
        }

        if ($mpp) {
            foreach ([6, 18] as $minsAgo) {
                LoketPulse::create([
                    'public_office_id' => $mpp->id,
                    'pulse_type' => LoketPulse::TYPE_LANCAR,
                    'wait_minutes' => 12,
                    'note' => 'Antrean digital tertib dan blanko KTP tersedia di gerai MPP.',
                    'reporter_lat' => $mpp->latitude,
                    'reporter_lng' => $mpp->longitude,
                    'distance_meters' => 30,
                    'gps_verified' => true,
                    'expires_at' => $expiresAt,
                    'created_at' => now()->subMinutes($minsAgo),
                    'updated_at' => now()->subMinutes($minsAgo),
                ]);
            }
        }

        if ($satpas) {
            LoketPulse::create([
                'public_office_id' => $satpas->id,
                'pulse_type' => LoketPulse::TYPE_PADAT,
                'wait_minutes' => 48,
                'note' => 'Antrean uji praktik pagi cukup padat, disarankan datang setelah pukul 13.00.',
                'reporter_lat' => $satpas->latitude,
                'reporter_lng' => $satpas->longitude,
                'distance_meters' => 80,
                'gps_verified' => true,
                'expires_at' => $expiresAt,
                'created_at' => now()->subMinutes(15),
                'updated_at' => now()->subMinutes(15),
            ]);
        }
    }

    private function seedDemoFamilyPacket(): void
    {
        $mpp = PublicOffice::where('city', 'Semarang')->where('type', 'mpp')->first();

        FamilyCarePacket::firstOrCreate(
            ['token' => 'demo-lansia-mpp'],
            [
                'creator_name' => 'Rizki (Anak)',
                'recipient_name' => 'Ibu Siti',
                'service_title' => 'Penggantian e-KTP Rusak / Terkelupas',
                'office_name' => $mpp?->name ?? 'Mal Pelayanan Publik (MPP) Kota Semarang',
                'office_address' => $mpp?->address ?? 'Jl. Pemuda No. 148, Kota Semarang',
                'office_lat' => $mpp?->latitude ?? -6.9825,
                'office_lng' => $mpp?->longitude ?? 110.4126,
                'fee_label' => 'GRATIS (Rp 0)',
                'legal_basis' => 'UU No. 24 Tahun 2013 Pasal 79A & Perpres No. 96 Tahun 2018',
                'language' => 'jv',
                'checklist_items' => [
                    'e-KTP asli yang rusak / terkelupas (sudah di map hijau)',
                    'Fotokopi Kartu Keluarga (KK) terbaru',
                    'Tidak perlu surat pengantar RT/RW',
                ],
                'family_phone' => '6281234567890',
                'notes' => 'Langsung masuk pintu utama MPP lalu ambil nomor antrean Loket Disdukcapil.',
            ]
        );
    }
}
