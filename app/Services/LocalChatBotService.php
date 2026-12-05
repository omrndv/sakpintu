<?php

namespace App\Services;

use App\Models\CivicService;
use App\Models\PublicOffice;

/**
 * Hybrid AI assistant for SAKPINTU Live Chat:
 * Uses Gemini API grounded to verified DB catalog when GEMINI_API_KEY is configured,
 * and seamlessly falls back to the deterministic local rule engine otherwise.
 */
class LocalChatBotService
{
    public function __construct(
        private readonly GeminiService $gemini
    ) {}

    /**
     * @param  array<int, array{sender_type: string, body: string}>  $history
     */
    public function reply(string $message, array $history = []): string
    {
        $q = mb_strtolower(trim($message));

        // 1. Immediate human escalation intent (always deterministic)
        if ($this->matchesAny($q, ['cs', 'admin', 'manusia', 'agen', 'petugas', 'orang asli', 'hubungkan', 'operator'])) {
            return "Siap! Kalau ingin langsung ngobrol dengan CS manusia, silakan klik tombol **\"Chat dengan Agen (CS)\"** di bagian atas kotak chat ini ya. Tim CS kami akan langsung masuk menggantikan saya.";
        }

        // 2. Try Gemini API grounded with verified catalog & office counts
        if ($this->gemini->isConfigured()) {
            $catalogContext = $this->buildGroundedCatalogContext();
            $aiReply = $this->gemini->chatWithContext($message, $catalogContext, $history);
            if ($aiReply !== null) {
                return $aiReply;
            }
        }

        // 3. Deterministic local fallback
        return $this->localFallbackReply($message, $q);
    }

    private function buildGroundedCatalogContext(): string
    {
        $services = CivicService::orderBy('priority_order')->get();
        $officeCount = PublicOffice::count();

        $lines = $services->map(function (CivicService $s) {
            $reqs = collect($s->requirements ?? [])->pluck('label')->take(4)->implode('; ');

            return "- {$s->name} ({$s->slug}) | Instansi: {$s->agency} | Tarif Resmi: {$s->formatted_fee} | Dasar Hukum: {$s->legal_basis} | SLA: {$s->sla_estimate} | Syarat: {$reqs}";
        })->implode("\n");

        return "Jumlah titik kantor layanan di peta pilot (5 kota): {$officeCount}.\nDaftar layanan terverifikasi:\n{$lines}";
    }

    private function localFallbackReply(string $message, string $q): string
    {
        // Greeting
        if ($this->matchesAny($q, ['halo', 'hai', 'hello', 'assalamualaikum', 'pagi', 'siang', 'sore', 'malam', 'permisi'])) {
            return "Halo! Saya Asisten AI SAKPINTU. Anda bisa tanya soal:\n• Syarat & tarif resmi dokumen (KTP, SIM, STNK, Paspor, SKCK, NIB)\n• Lokasi instansi terdekat & warna Radar Pungli (Hijau–Hitam)\n• Cara lapor pungli & cek status tiket\n\nKalau butuh bantuan CS manusia, tinggal klik tombol \"Chat dengan Agen (CS)\" di atas.";
        }

        // Pungli / reporting / ticket tracking
        if ($this->matchesAny($q, ['pungli', 'calo', 'bayar mahal', 'diminta uang', 'lapor', 'tiket', 'status laporan', 'pengaduan'])) {
            return "Jika Anda diminta biaya di luar tarif resmi:\n1. Cek selisih tarif & salin draft SP4N-LAPOR! di menu **Radar Pungli**.\n2. Buat tiket pelaporan resmi di **Portal Warga** agar diverifikasi CS dan diteruskan langsung ke instansi pengawas (Propam/Inspektorat/Ombudsman).\n3. Anda bisa memantau progres tiketnya secara langsung.\n\nIngin dibantu langsung oleh tim CS kami? Klik tombol **\"Chat dengan Agen (CS)\"** di atas.";
        }

        // Maps & Radar 4 colors
        if ($this->matchesAny($q, ['peta', 'maps', 'lokasi', 'terdekat', 'gps', 'warna', 'hitam', 'merah', 'rute', 'arah'])) {
            return "Buka menu **Peta** lalu klik **GPS Saya** untuk melihat instansi terdekat. Anda juga bisa ketik tujuan seperti *\"ingin buat SIM\"* untuk melihat rute berantai (1. Tes Kesehatan → 2. Uji Praktik → 3. Cetak SIM).\n\nArti warna pin Radar Pungli:\n• Hijau: Bersih (90–100%)\n• Kuning: Waspada (70–89%)\n• Merah: Rawan Pungli (40–69%)\n• Hitam: Zona Kritis (<40%)\n\nLogin sebagai Warga untuk mengaktifkan navigasi belokan real-time!";
        }

        // Photo inspection / compression
        if ($this->matchesAny($q, ['foto', 'kompres', 'buram', 'kb', 'berkas', 'unggah', 'upload', 'mpaspor', 'm-paspor'])) {
            return "Untuk mengecek ketajaman dan mengompres foto KTP/KK/Pasfoto agar lolos portal M-Paspor, IKD, atau OSS (≤200 KB), buka menu **Cek Berkas**. Semua proses berjalan 100% di HP/browser Anda tanpa pernah diunggah ke server.";
        }

        // Official A4 letter generator
        if ($this->matchesAny($q, ['surat', 'kehilangan', 'kuasa', 'domisili', 'pdf', 'cetak', 'a4'])) {
            return "Anda bisa membuat Surat Pernyataan Kehilangan, Surat Kuasa, Surat Domisili, atau Perubahan Data secara gratis di menu **Studio Surat**. Tinggal isi data, cek pratinjau kertas A4, lalu cetak atau simpan PDF.";
        }

        // Specific service lookup from database (SIM, KTP, KK, Paspor, SKCK, STNK, NIB)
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

        // Default helpful fallback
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
