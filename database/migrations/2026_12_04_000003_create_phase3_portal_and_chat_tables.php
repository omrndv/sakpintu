<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 30)->default('citizen')->after('password')->index(); // citizen, cs, agency, super_admin
            $table->string('agency_type', 40)->nullable()->after('role')->index(); // polisi, pemda, imigrasi, ombudsman
            $table->string('agency_name', 120)->nullable()->after('agency_type');
        });

        Schema::create('pungli_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('reporter_name', 100);
            $table->string('reporter_contact', 100)->nullable();
            $table->foreignId('civic_service_id')->nullable()->constrained('civic_services')->nullOnDelete();
            $table->foreignId('public_office_id')->nullable()->constrained('public_offices')->nullOnDelete();
            $table->string('office_name', 150);
            $table->string('city', 80);
            $table->unsignedInteger('official_fee')->default(0);
            $table->unsignedInteger('amount_asked')->default(0);
            $table->unsignedInteger('pungli_delta')->default(0);
            $table->text('chronology');
            $table->string('status', 30)->default('submitted')->index(); // submitted, verified_cs, assigned_agency, in_progress, resolved, rejected
            $table->string('target_agency_type', 40)->nullable()->index(); // polisi, pemda, imigrasi, ombudsman
            $table->foreignId('handled_by_cs_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('handled_by_agency_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('cs_note')->nullable();
            $table->text('agency_response')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 64)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('visitor_name', 100)->default('Warga');
            $table->string('status', 30)->default('bot')->index(); // bot, waiting_cs, assigned_cs, closed
            $table->foreignId('assigned_cs_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });

        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chat_session_id')->constrained('chat_sessions')->cascadeOnDelete();
            $table->string('sender_type', 20); // user, bot, cs, system
            $table->string('sender_name', 100);
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
        Schema::dropIfExists('chat_sessions');
        Schema::dropIfExists('pungli_tickets');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'agency_type', 'agency_name']);
        });
    }
};
