<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * BUS / ARMADA
         * Kendaraan fisik milik PO Bus.
         * Setiap bus punya nomor polisi, tipe, dan fasilitas.
         */
        Schema::create('buses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('po_id')->constrained()->cascadeOnDelete();
            $table->foreignId('bus_type_id')->constrained();

            $table->string('name');                    // Nama armada: "Haryanto 1A", "Eksekutif 07"
            $table->string('number_plate');            // Nomor polisi: B 1234 ABC
            $table->string('number_plate_rear')->nullable(); // Plat belakang (beberapa PO beda)

            // Identitas armada
            $table->string('chassis_number')->nullable();
            $table->string('engine_number')->nullable();
            $table->string('manufacture_year', 4)->nullable();
            $table->string('brand')->nullable();        // Mercedes-Benz, Scania, Hino, Isuzu
            $table->string('model')->nullable();        // OH 1521, K410, R500

            // Fasilitas (array of facility keys)
            $table->json('facilities')->nullable();

            // Foto armada
            $table->json('images')->nullable();

            // Total kursi (denormalisasi dari bus_type)
            $table->unsignedTinyInteger('total_seats');

            // Status armada
            $table->enum('status', ['active', 'maintenance', 'inactive'])->default('active');
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['po_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buses');
    }
};
