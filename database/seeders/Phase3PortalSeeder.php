<?php

namespace Database\Seeders;

use App\Services\DemoDataResetService;
use Illuminate\Database\Seeder;

class Phase3PortalSeeder extends Seeder
{
    public function run(): void
    {
        app(DemoDataResetService::class)->reset(enforceGuard: false);
    }
}
