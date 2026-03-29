<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * PEMBAYARAN
         *
         * Rekaman setiap attempt pembayaran.
         * Satu booking bisa punya beberapa payment records
         * (misalnya gagal lalu coba ulang).
         *
         * Gateway: Midtrans | DOKU | Xendit
         */
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();

            // Gateway yang dipakai
            $table->string('gateway');                  // midtrans | doku | xendit
            $table->string('payment_method')->nullable(); // bank_transfer | ewallet | qris | cc

            // Nomor referensi
            $table->string('gateway_transaction_id')->nullable();   // ID dari gateway
            $table->string('gateway_order_id')->nullable();         // Order ID kita ke gateway
            $table->string('va_number')->nullable();                // Virtual Account number
            $table->string('payment_code')->nullable();             // Kode bayar (Alfamart, dll)

            // Jumlah
            $table->unsignedInteger('amount');
            $table->string('currency', 3)->default('IDR');

            // Status
            $table->string('status')->default('pending');  // PaymentStatus enum

            // Response dari gateway (untuk debugging)
            $table->json('gateway_response')->nullable();
            $table->json('webhook_payload')->nullable();

            // Waktu
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            // Catatan
            $table->text('failure_reason')->nullable();

            $table->timestamps();

            $table->index(['booking_id', 'status']);
            $table->index('gateway_transaction_id');
            $table->index(['status', 'expires_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
