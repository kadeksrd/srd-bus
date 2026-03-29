<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * RUTE BUS
         * Rute dari kota asal ke kota tujuan.
         * Satu rute bisa punya banyak jadwal (schedules).
         * Contoh: Jakarta → Yogyakarta, Bandung → Surabaya
         */
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('po_id')->constrained()->cascadeOnDelete();
            $table->foreignId('origin_city_id')->constrained('cities');
            $table->foreignId('destination_city_id')->constrained('cities');

            $table->string('name');               // "Jakarta - Yogyakarta"
            $table->string('slug')->unique();     // jakarta-yogyakarta-haryanto

            // Durasi & jarak
            $table->unsignedSmallInteger('duration_minutes'); // Estimasi tempuh
            $table->unsignedSmallInteger('distance_km')->nullable();

            // SEO
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();

            // Popularitas rute (untuk sorting)
            $table->unsignedInteger('popularity')->default(0);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['origin_city_id', 'destination_city_id']);
            $table->index(['po_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
