<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loket_pulses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('public_office_id')->constrained('public_offices')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('pulse_type', 32)->index(); // lancar, padat, blanko_habis, server_eror, ada_calo
            $table->unsignedSmallInteger('wait_minutes')->nullable();
            $table->string('note', 200)->nullable();
            $table->decimal('reporter_lat', 10, 7)->nullable();
            $table->decimal('reporter_lng', 10, 7)->nullable();
            $table->unsignedInteger('distance_meters')->nullable();
            $table->boolean('gps_verified')->default(false);
            $table->timestamp('expires_at')->index();
            $table->timestamps();
        });

        Schema::create('family_care_packets', function (Blueprint $table) {
            $table->id();
            $table->string('token', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('creator_name', 100)->default('Keluarga');
            $table->string('recipient_name', 100)->default('Bapak / Ibu');
            $table->string('service_title', 160);
            $table->string('office_name', 160);
            $table->string('office_address', 255)->nullable();
            $table->decimal('office_lat', 10, 7)->nullable();
            $table->decimal('office_lng', 10, 7)->nullable();
            $table->string('fee_label', 120)->default('GRATIS (Rp 0)');
            $table->string('legal_basis', 220)->nullable();
            $table->string('language', 8)->default('jv'); // jv, su, id
            $table->json('checklist_items')->nullable();
            $table->string('family_phone', 32)->nullable();
            $table->string('notes', 300)->nullable();
            $table->string('last_ping_status', 32)->nullable();
            $table->timestamp('last_ping_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_care_packets');
        Schema::dropIfExists('loket_pulses');
    }
};
