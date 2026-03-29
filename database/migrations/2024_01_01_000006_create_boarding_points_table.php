<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * TITIK NAIK (Boarding Points / Agen / Pool)
         *
         * Di Indonesia, penumpang tidak naik di terminal saja.
         * Mereka bisa naik di:
         *   - Pool resmi PO (kantor cabang)
         *   - Agen bus (toko/agen tiket independen)
         *   - Terminal bus
         *   - Rest area / pom bensin tertentu
         *
         * Contoh PO Haryanto rute Jakarta-Semarang:
         *   Boarding: Pool Pulogadung, Agen Bekasi Timur, Terminal Kampung Rambutan
         */
        Schema::create('boarding_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('city_id')->constrained();
            $table->foreignId('po_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name');               // Pool Haryanto Pulogadung
            $table->string('slug')->unique();
            $table->string('short_name');         // Pulogadung (tampil di tiket)
            $table->string('type');               // pool | agen | terminal | rest_area

            // Alamat lengkap
            $table->text('address');
            $table->string('kelurahan')->nullable();
            $table->string('kecamatan')->nullable();
            $table->string('kabupaten_kota')->nullable();
            $table->string('provinsi')->nullable();
            $table->string('kode_pos', 10)->nullable();

            // Koordinat untuk maps
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('google_maps_url')->nullable();

            // Kontak agen/pool
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('contact_person')->nullable();

            // Jam operasional
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->string('operational_notes')->nullable();  // "Buka 24 jam"

            // Fasilitas titik naik
            $table->boolean('has_waiting_room')->default(false);
            $table->boolean('has_toilet')->default(false);
            $table->boolean('has_parking')->default(false);
            $table->boolean('has_musholla')->default(false);

            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);

            $table->timestamps();

            $table->index(['city_id', 'is_active']);
            $table->index(['po_id', 'city_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boarding_points');
    }
};
