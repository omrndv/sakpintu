<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SakpintuSeeder::class,
            PublicOfficeSeeder::class,
            SuperGongSeeder::class,
        ]);

        if (app()->isLocal() || config('app.debug') || filter_var(env('SAKPINTU_DEMO_LOGIN', false), FILTER_VALIDATE_BOOLEAN)) {
            $this->call(Phase3PortalSeeder::class);
        }
    }
}
