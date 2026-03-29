<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * JADWAL BUS (Schedules)
         *
         * Ini adalah inti dari sistem booking.
         * Jadwal = 1 keberangkatan bus pada waktu tertentu.
         *
         * Contoh:
         *   PO Haryanto | Jakarta → Semarang
         *   Berangkat: 20:00 WIB | Tiba: 05:00 WIB (+1)
         *   Bus: Executive 2-2 | Harga: Rp 145.000
         */
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained();
            $table->foreignId('bus_id')->constrained();
            $table->foreignId('po_id')->constrained();  // Denormalized untuk query cepat

            $table->string('slug')->unique();            // haryanto-jkt-smg-2000

            // Waktu keberangkatan & kedatangan
            $table->time('departure_time');              // 20:00
            $table->time('arrival_time');                // 05:00
            $table->unsignedTinyInteger('arrival_day_offset')->default(0); // +0, +1, +2 hari

            // Durasi aktual (menit)
            $table->unsignedSmallInteger('duration_minutes');

            // Harga dasar (bisa ada harga per kursi di schedule_seats)
            $table->unsignedInteger('base_price');
            $table->unsignedInteger('child_price')->nullable();  // Harga anak (jika ada)

            // Hari operasi (0=Minggu, 1=Sen, ..., 6=Sab)
            // null = setiap hari
            $table->json('operate_days')->nullable();

            // Titik naik yang tersedia di jadwal ini
            // Pivot akan ada di schedule_boarding_points
            // Titik turun di schedule_drop_points

            // Fasilitas spesifik jadwal (override dari bus)
            $table->json('facilities')->nullable();

            // Kode jadwal internal PO
            $table->string('po_schedule_code')->nullable();

            // Total kursi (denormalized)
            $table->unsignedTinyInteger('total_seats');
            $table->unsignedTinyInteger('available_seats');

            // Status jadwal
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();           // Catatan khusus jadwal

            $table->timestamps();
            $table->softDeletes();

            $table->index(['route_id', 'is_active']);
            $table->index(['po_id', 'is_active']);
            $table->index('departure_time');
        });

        /**
         * TITIK NAIK PER JADWAL
         * Setiap jadwal punya titik naik berbeda beserta jam naik-nya
         */
        Schema::create('schedule_boarding_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('boarding_point_id')->constrained()->cascadeOnDelete();

            // Jam penumpang dijemput di titik ini
            $table->time('pickup_time');

            // Urutan titik naik (Pool dulu, lalu agen-agen)
            $table->unsignedTinyInteger('sort_order')->default(0);

            $table->boolean('is_active')->default(true);

            $table->unique(['schedule_id', 'boarding_point_id']);
        });

        /**
         * TITIK TURUN PER JADWAL
         */
        Schema::create('schedule_drop_points', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('drop_point_id')->constrained()->cascadeOnDelete();

            // Estimasi jam tiba di drop point ini
            $table->time('estimated_arrival_time');
            $table->unsignedTinyInteger('arrival_day_offset')->default(0);

            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->unique(['schedule_id', 'drop_point_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_drop_points');
        Schema::dropIfExists('schedule_boarding_points');
        Schema::dropIfExists('schedules');
    }
};
