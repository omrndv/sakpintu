<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_name');
            $table->string('actor_role', 64);
            $table->string('action', 64)->index();
            $table->string('target_type', 64)->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->string('target_label');
            $table->text('summary');
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->text('reason')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('system_settings', function (Blueprint $table) {
            $table->string('key', 100)->primary();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        Schema::table('public_offices', function (Blueprint $table) {
            if (! Schema::hasColumn('public_offices', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('pungli_note');
            }
            if (! Schema::hasColumn('public_offices', 'manual_score_reason')) {
                $table->text('manual_score_reason')->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('public_offices', function (Blueprint $table) {
            $cols = array_filter(['is_active', 'manual_score_reason'], fn ($c) => Schema::hasColumn('public_offices', $c));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });

        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('admin_audit_logs');
    }
};
