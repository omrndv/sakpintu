<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_offices', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('type', 40)->index(); // klinik_sim, satpas, polsek, dukcapil, imigrasi, mpp
            $table->string('category_label', 80);
            $table->string('city', 60)->index();
            $table->string('address');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('opening_hours', 100)->default('Senin–Jumat, 08.00–15.00');
            $table->json('services');
            $table->unsignedTinyInteger('clean_rate')->default(95); // 0-100%
            $table->unsignedInteger('reports_count')->default(12);
            $table->text('pungli_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_offices');
    }
};
