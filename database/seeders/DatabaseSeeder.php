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

        if (config('sakpintu.demo_login', false)) {
            $this->call(Phase3PortalSeeder::class);
        }
    }
}
