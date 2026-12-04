<?php

namespace App\Services;

use App\Models\CivicService;
use App\Models\PublicOffice;

/**
 * Local rule-based AI assistant for SAKPINTU Live Chat.
 * Designed with a single `reply(string $message): string` entry point so it can be
 * swapped or augmented with Gemini API later without changing the ChatController.
 */
class LocalChatBotService
{
    public function reply(string $message): string
    {
        $q = mb_strtolower(trim($message));

        // 1. Human escalation intent
        if ($this->matchesAny($q, ['cs', 'admin', 'manusia', 'agen', 'petugas', 'orang asli', 'hubungkan', 'operator'])) {
            return "Siap! Kalau ingin langsung ngobrol dengan CS manusia, silakan klik tombol **\"Chat dengan Agen (CS)\"** di bagian atas kotak chat ini ya. Tim CS kami akan langsung masuk menggantikan saya.";
        }

        // 2. Greeting
        if ($this->matchesAny($q, ['halo', 'hai', 'hello', 'assalamualaikum', 'pagi', 'siang', 'sore', 'malam', 'permisi'])) {
            return "Halo! Saya Asisten AI SAKPINTU. Anda bisa tanya soal:\n• Syarat & tarif resmi dokumen (KTP, SIM, STNK, Paspor, SKCK, NIB)\n• Lokasi instansi terdekat & warna Radar Pungli (Hijau–Hitam)\n• Cara lapor pungli & cek status tiket\n\nKalau butuh bantuan CS manusia, tinggal klik tombol \"Chat dengan Agen (CS)\" di atas.";
        }

        // 3. Pungli / reporting / ticket tracking
        if ($this->matchesAny($q, ['pungli', 'calo', 'bayar mahal', 'diminta uang', 'lapor', 'tiket', 'status laporan', 'pengaduan'])) {
            return "Jika Anda diminta biaya di luar tarif resmi:\n1. Cek selisih tarif & salin draft SP4N-LAPOR! di menu **Radar Pungli**.\n2. Buat tiket pelaporan resmi di **Portal Warga** agar diverifikasi CS dan diteruskan langsung ke instansi pengawas (Propam/Inspektorat/Ombudsman).\n3. Anda bisa memantau progres tiketnya secara langsung.\n\nIngin dibantu langsung oleh tim CS kami? Klik tombol **\"Chat dengan Agen (CS)\"** di atas.";
        }

        // 4. Maps & Radar 4 colors
        if ($this->matchesAny($q, ['peta', 'maps', 'lokasi', 'terdekat', 'gps', 'warna', 'hitam', 'merah', 'rute', 'arah'])) {
            return "Buka menu **Peta** lalu klik **GPS Saya** untuk melihat instansi terdekat. Anda juga bisa ketik tujuan seperti *\"ingin buat SIM\"* untuk melihat rute berantai (1. Tes Kesehatan → 2. Uji Praktik → 3. Cetak SIM).\n\nArti warna pin Radar Pungli:\n• Hijau: Bersih (90–100%)\n• Kuning: Waspada (70–89%)\n• Merah: Rawan Pungli (40–69%)\n• Hitam: Zona Kritis (<40%)\n\nLogin sebagai Warga untuk mengaktifkan navigasi belokan real-time!";
        }

        // 5. Photo inspection / compression
        if ($this->matchesAny($q, ['foto', 'kompres', 'buram', 'kb', 'berkas', 'unggah', 'upload', 'mpaspor', 'm-paspor'])) {
            return "Untuk mengecek ketajaman dan mengompres foto KTP/KK/Pasfoto agar lolos portal M-Paspor, IKD, atau OSS (≤200 KB), buka menu **Cek Berkas**. Semua proses berjalan 100% di HP/browser Anda tanpa pernah diunggah ke server.";
        }

        // 6. Official A4 letter generator
        if ($this->matchesAny($q, ['surat', 'kehilangan', 'kuasa', 'domisili', 'pdf', 'cetak', 'a4'])) {
            return "Anda bisa membuat Surat Pernyataan Kehilangan, Surat Kuasa, Surat Domisili, atau Perubahan Data secara gratis di menu **Studio Surat**. Tinggal isi data, cek pratinjau kertas A4, lalu cetak atau simpan PDF.";
        }

        // 7. Specific service lookup from database (SIM, KTP, KK, Paspor, SKCK, STNK, NIB)
        $serviceMap = [
            'sim' => 'sim',
            'ktp' => 'ktp',
            'kk' => 'kk',
            'kartu keluarga' => 'kk',
            'paspor' => 'paspor',
            'skck' => 'skck',
            'stnk' => 'stnk',
            'nib' => 'nib',
            'umkm' => 'nib',
            'pindah' => 'pindah',
        ];

        foreach ($serviceMap as $keyword => $slugHint) {
            if (str_contains($q, $keyword)) {
                $service = CivicService::where('slug', 'like', "%{$slugHint}%")
                    ->orWhere('name', 'like', "%{$keyword}%")
                    ->first();

                if ($service) {
                    $reqLabels = collect($service->requirements ?? [])
                        ->take(4)
                        ->pluck('label')
                        ->map(fn ($l) => "• {$l}")
                        ->implode("\n");

                    $officeCount = PublicOffice::count();

                    return "Info **{$service->name}** ({$service->agency}):\n• Tarif Resmi: **{$service->formatted_fee}**\n• Dasar Hukum: {$service->legal_basis}\n• Estimasi SLA: {$service->sla_estimate}\n\nSyarat utama:\n{$reqLabels}\n\nBuka menu **Diagnosa** untuk melihat contoh foto berkasnya, atau buka **Peta** ({$officeCount} titik instansi) untuk cari lokasi terdekat!";
                }
            }
        }

        // 8. Default helpful fallback
        return "Saya belum menemukan jawaban persis untuk \"{$message}\". Coba tanyakan nama dokumennya (misal: *syarat bikin SIM*, *tarif KTP hilang*, *cara lapor pungli*, atau *peta instansi terdekat*).\n\nKalau ingin penjelasan langsung dari manusia, klik tombol **\"Chat dengan Agen (CS)\"** di atas kotak chat ya!";
    }

    private function matchesAny(string $haystack, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($haystack, $needle)) {
                return true;
            }
        }

        return false;
    }
}
