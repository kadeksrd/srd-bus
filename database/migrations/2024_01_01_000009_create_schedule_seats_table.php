<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * KURSI PER JADWAL PER TANGGAL (Schedule Seats)
         *
         * Ini adalah representasi status setiap kursi
         * untuk jadwal tertentu pada tanggal tertentu.
         *
         * Kenapa per tanggal?
         * Karena jadwal yang sama berjalan setiap hari,
         * tapi kursi di tanggal A belum tentu sama statusnya
         * dengan tanggal B.
         *
         * Kursi ini di-generate otomatis saat ada booking query
         * (lazy generation) atau pre-generated untuk tanggal
         * yang akan datang.
         */
        Schema::create('schedule_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->date('travel_date');               // Tanggal perjalanan

            // Info kursi (dari bus_type layout)
            $table->string('seat_number', 10);         // 1A, 1B, 2A, dll
            $table->string('seat_type');               // SeatType enum
            $table->string('deck')->default('main');   // main | upper | lower
            $table->unsignedTinyInteger('row_number');
            $table->string('col_label', 2);            // A, B, C, D

            // Harga kursi (bisa berbeda dari base_price untuk kelas premium)
            $table->unsignedInteger('price');

            // Status
            $table->string('status')->default('available');  // SeatStatus enum

            $table->timestamps();

            $table->unique(['schedule_id', 'travel_date', 'seat_number']);
            $table->index(['schedule_id', 'travel_date', 'status']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_seats');
    }
};
