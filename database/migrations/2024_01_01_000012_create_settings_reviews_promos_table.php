<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * SETTINGS — Konfigurasi dinamis sistem
         * Termasuk: gateway aktif, tracking pixels, biaya layanan, dll
         */
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group')->default('general');  // general | payment | seo | tracking
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('type')->default('string');   // string | boolean | integer | json
            $table->string('label')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_public')->default(false); // Apakah bisa diakses di frontend
            $table->timestamps();

            $table->index('group');
        });

        /**
         * ULASAN (Reviews)
         * Review penumpang untuk PO Bus / jadwal tertentu
         */
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('po_id')->constrained()->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();

            // Rating 1-5
            $table->unsignedTinyInteger('rating');
            $table->unsignedTinyInteger('rating_ketepatan')->nullable();  // Ketepatan waktu
            $table->unsignedTinyInteger('rating_kebersihan')->nullable(); // Kebersihan bus
            $table->unsignedTinyInteger('rating_pelayanan')->nullable();  // Pelayanan crew
            $table->unsignedTinyInteger('rating_kenyamanan')->nullable(); // Kenyamanan kursi

            $table->text('comment')->nullable();
            $table->json('images')->nullable();          // Foto ulasan

            // Moderasi
            $table->boolean('is_approved')->default(false);
            $table->timestamp('approved_at')->nullable();
            $table->string('rejected_reason')->nullable();

            $table->timestamps();

            $table->index(['po_id', 'is_approved']);
            $table->unique('booking_id');               // 1 booking = 1 ulasan
        });

        /**
         * PROMO / DISKON
         */
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();           // RAMADAN50, LEBARAN2024
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();

            // Tipe diskon: percent | fixed
            $table->enum('discount_type', ['percent', 'fixed']);
            $table->unsignedInteger('discount_value');  // 50 (persen) atau 25000 (rupiah)
            $table->unsignedInteger('max_discount')->nullable(); // Maksimum diskon (untuk persen)
            $table->unsignedInteger('min_purchase')->default(0); // Minimum transaksi

            // Pembatasan
            $table->unsignedInteger('quota')->nullable();         // Total kuota pakai
            $table->unsignedInteger('quota_per_user')->default(1); // Per user
            $table->unsignedInteger('used_count')->default(0);

            // Berlaku untuk
            $table->foreignId('po_id')->nullable()->constrained()->nullOnDelete(); // null = semua PO
            $table->json('applicable_routes')->nullable();    // null = semua rute
            $table->json('applicable_bus_classes')->nullable();

            $table->date('valid_from');
            $table->date('valid_until');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

        /**
         * PROMO USAGE — Tracking pemakaian promo
         */
        Schema::create('promo_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('discount_applied');
            $table->timestamps();

            $table->index(['promo_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_usages');
        Schema::dropIfExists('promos');
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('settings');
    }
};
