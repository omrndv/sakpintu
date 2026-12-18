<?php

namespace App\Console\Commands;

use App\Services\DemoDataResetService;
use Illuminate\Console\Command;
use Throwable;

class DemoResetCommand extends Command
{
    protected $signature = 'demo:reset';

    protected $description = 'Reset data demo SAKPINTU (akun, tiket, chat, dan unggahan uji) secara selektif tanpa migrate:fresh.';

    public function handle(DemoDataResetService $service): int
    {
        if (! DemoDataResetService::isDemoStaffMode()) {
            $this->error('Ditolak: aktifkan SAKPINTU_DEMO_LOGIN=true dan SAK_DEMO_STAFF_LOGIN=true untuk menjalankan demo:reset.');

            return self::FAILURE;
        }

        try {
            $result = $service->reset(true);
        } catch (Throwable $e) {
            $this->error('Gagal mereset data demo: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->info("Reset demo SAKPINTU selesai: {$result['tickets']} tiket, {$result['chat_sessions']} sesi chat, {$result['cleaned_uploads']} berkas uji dibersihkan.");

        return self::SUCCESS;
    }
}
