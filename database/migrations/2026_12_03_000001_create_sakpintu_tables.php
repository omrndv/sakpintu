<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('civic_services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('short_name');
            $table->string('category');
            $table->string('agency');
            $table->unsignedInteger('official_fee')->default(0);
            $table->string('fee_note');
            $table->string('legal_basis');
            $table->string('sla_estimate');
            $table->string('official_portal_name');
            $table->string('official_portal_url');
            $table->json('keywords');
            $table->json('prerequisites')->nullable();
            $table->json('requirements');
            $table->json('steps');
            $table->text('anti_pungli_tip');
            $table->string('default_letter_template')->nullable();
            $table->unsignedSmallInteger('priority_order')->default(50);
            $table->date('verified_at');
            $table->timestamps();
        });

        Schema::create('transparency_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('civic_service_id')->constrained('civic_services')->cascadeOnDelete();
            $table->string('city');
            $table->string('office_name');
            $table->unsignedInteger('amount_asked')->default(0);
            $table->unsignedInteger('official_fee_snapshot')->default(0);
            $table->unsignedInteger('pungli_delta')->default(0);
            $table->unsignedSmallInteger('wait_minutes')->default(30);
            $table->unsignedTinyInteger('rating')->default(4);
            $table->text('notes')->nullable();
            $table->boolean('is_sample')->default(false);
            $table->string('status')->default('verified');
            $table->timestamps();
        });

        Schema::create('rule_suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('civic_service_id')->nullable()->constrained('civic_services')->nullOnDelete();
            $table->string('city')->nullable();
            $table->text('description');
            $table->string('source_url')->nullable();
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rule_suggestions');
        Schema::dropIfExists('transparency_reports');
        Schema::dropIfExists('civic_services');
    }
};
