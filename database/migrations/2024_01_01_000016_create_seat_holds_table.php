<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        /**
         * SEAT HOLDS (Temporary Lock)
         *
         * Saat penumpang sedang di proses checkout,
         * kursi dikunci sementara agar tidak bisa dipesan
         * oleh penumpang lain.
         *
         * Expired otomatis setelah X menit (default: 10 menit untuk hold,
         * atau sampai booking expiry untuk yang sudah checkout).
         */
        Schema::create('seat_holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_seat_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->date('travel_date');
            $table->string('seat_number', 10);

            // Siapa yang hold
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_id')->nullable();  // Untuk guest

            // Booking yang terkait (setelah checkout)
            $table->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamp('expires_at');
            $table->timestamps();

            $table->index(['schedule_seat_id', 'expires_at']);
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seat_holds');
    }
};
