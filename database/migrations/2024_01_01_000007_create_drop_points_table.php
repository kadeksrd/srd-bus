<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * TITIK TURUN (Drop Points)
         *
         * Serupa dengan boarding_points, penumpang bisa turun di:
         *   - Pool tujuan
         *   - Terminal
         *   - Titik drop spesifik (simpang, alun-alun, dll)
         *
         * Beberapa PO memisahkan drop point dari boarding point.
         * Contoh: PO Rosalia Indah bisa nurunin di Solo Balapan,
         * Terminal Tirtonadi, atau kantor pool Palur.
         */
        Schema::create('drop_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained();
            $table->foreignId('po_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_name');
            $table->string('type');               // pool | terminal | simpang | lainnya

            $table->text('address');
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten_kota')->nullable();
            $table->string('provinsi')->nullable();

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('google_maps_url')->nullable();

            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();

            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['city_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drop_points');
    }
};
