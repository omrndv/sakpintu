<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->whereIn('role', ['warga', ''])
            ->orWhereNull('role')
            ->update(['role' => 'citizen']);
    }

    public function down(): void
    {
        // Canonical role is 'citizen'; irreversible normalization
    }
};
