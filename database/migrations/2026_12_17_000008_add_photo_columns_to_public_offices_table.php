<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('public_offices', function (Blueprint $table) {
            if (! Schema::hasColumn('public_offices', 'photo_url')) {
                $table->string('photo_url', 500)->nullable()->after('source_uri');
            }
            if (! Schema::hasColumn('public_offices', 'photo_source')) {
                $table->string('photo_source', 40)->nullable()->after('photo_url');
            }
            if (! Schema::hasColumn('public_offices', 'photo_attribution')) {
                $table->string('photo_attribution', 255)->nullable()->after('photo_source');
            }
            if (! Schema::hasColumn('public_offices', 'photo_license')) {
                $table->string('photo_license', 80)->nullable()->after('photo_attribution');
            }
            if (! Schema::hasColumn('public_offices', 'photo_source_url')) {
                $table->string('photo_source_url', 500)->nullable()->after('photo_license');
            }
        });
    }

    public function down(): void
    {
        Schema::table('public_offices', function (Blueprint $table) {
            $columns = array_filter([
                Schema::hasColumn('public_offices', 'photo_source_url') ? 'photo_source_url' : null,
                Schema::hasColumn('public_offices', 'photo_license') ? 'photo_license' : null,
                Schema::hasColumn('public_offices', 'photo_attribution') ? 'photo_attribution' : null,
                Schema::hasColumn('public_offices', 'photo_source') ? 'photo_source' : null,
                Schema::hasColumn('public_offices', 'photo_url') ? 'photo_url' : null,
            ]);

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
