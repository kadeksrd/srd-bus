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
         * DATA PENUMPANG PER BOOKING
         *
         * Setiap kursi = satu penumpang.
         * Data penumpang diisi saat checkout.
         */
        Schema::create('booking_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();

            // Data penumpang
            $table->string('name');
            $table->string('id_type')->default('ktp');  // ktp | sim | passport | kk
            $table->string('id_number')->nullable();    // Nomor identitas

            // Detail
            $table->enum('gender', ['male', 'female']);
            $table->date('birth_date')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();

            // Kursi penumpang ini
            $table->string('seat_number', 10);
            $table->foreignId('schedule_seat_id')->nullable()->constrained()->nullOnDelete();

            // Harga kursi penumpang ini
            $table->unsignedInteger('seat_price');

            // Tipe: adult | child | infant
            $table->string('passenger_type')->default('adult');

            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('booking_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_passengers');
    }
};
