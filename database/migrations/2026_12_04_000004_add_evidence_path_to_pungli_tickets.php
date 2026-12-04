<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pungli_tickets', function (Blueprint $table) {
            $table->string('evidence_path')->nullable()->after('chronology');
        });
    }

    public function down(): void
    {
        Schema::table('pungli_tickets', function (Blueprint $table) {
            $table->dropColumn('evidence_path');
        });
    }
};
