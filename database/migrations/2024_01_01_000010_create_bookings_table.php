<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * BOOKING (Pemesanan)
         *
         * Satu booking = satu transaksi pemesanan tiket.
         * Bisa berisi beberapa penumpang (group booking).
         *
         * Contoh:
         *   Booking SPT-20241215-A3K7XP
         *   Jadwal: Haryanto Jakarta → Semarang, 20 Des 2024, 20:00
         *   Boarding: Pool Pulogadung
         *   Drop: Terminal Terboyo
         *   Penumpang: 2 orang (kursi 3A, 3B)
         *   Total: Rp 295.000 (2x Rp 145.000 + biaya layanan)
         */
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();           // SPT-20241215-A3K7XP
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('schedule_id')->constrained();
            $table->foreignId('po_id')->constrained();  // Denormalized

            // Data perjalanan
            $table->date('travel_date');
            $table->time('departure_time');             // Denormalized
            $table->time('arrival_time');               // Denormalized
            $table->unsignedTinyInteger('arrival_day_offset')->default(0);

            // Titik naik & turun
            $table->foreignId('boarding_point_id')->constrained();
            $table->foreignId('drop_point_id')->constrained();

            // Jumlah penumpang
            $table->unsignedTinyInteger('passenger_count');
            $table->json('seat_numbers');               // ["3A", "3B"]

            // Kalkulasi harga
            $table->unsignedInteger('subtotal');        // Total harga kursi
            $table->unsignedInteger('service_fee');     // Biaya layanan
            $table->unsignedInteger('discount')->default(0);
            $table->string('promo_code')->nullable();
            $table->unsignedInteger('total_amount');    // Yang dibayar

            // Kontak pemesan (bisa berbeda dari penumpang)
            $table->string('contact_name');
            $table->string('contact_phone');
            $table->string('contact_email');
            $table->string('contact_whatsapp')->nullable();

            // Status booking
            $table->string('status')->default('pending');  // BookingStatus enum

            // Waktu kadaluarsa pembayaran
            $table->timestamp('expires_at');

            // Catatan
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();

            // Sumber booking
            $table->string('source')->default('web');   // web | mobile | api | admin

            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status']);
            $table->index(['schedule_id', 'travel_date']);
            $table->index(['status', 'expires_at']);
            $table->index('po_id');
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
