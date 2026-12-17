<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_offices', function (Blueprint $table) {
            $table->string('phone', 40)->nullable()->after('opening_hours');
            $table->string('website_uri')->nullable()->after('phone');
            $table->string('provider_place_id', 160)->nullable()->index()->after('website_uri');
            $table->string('data_source', 40)->default('curated_demo')->after('provider_place_id');
            $table->string('verification_status', 40)->default('verified_curated')->after('data_source');
            $table->string('source_uri')->nullable()->after('verification_status');
            $table->timestamp('verified_at')->nullable()->after('source_uri');
        });
    }

    public function down(): void
    {
        Schema::table('public_offices', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'website_uri',
                'provider_place_id',
                'data_source',
                'verification_status',
                'source_uri',
                'verified_at',
            ]);
        });
    }
};
