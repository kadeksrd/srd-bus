<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * PO BUS (Perusahaan Otobus)
         * Entitas utama perusahaan bus di Indonesia.
         * Contoh: PO Haryanto, PO Rosalia Indah, PO Sinar Jaya
         */
        Schema::create('pos', function (Blueprint $table) {
            $table->id();
            $table->string('name');                          // Nama PO: "PO Haryanto"
            $table->string('slug')->unique();                // haryanto
            $table->string('code', 10)->unique();            // HRY, ROS, SNJ
            $table->string('logo')->nullable();              // Path logo
            $table->string('cover_image')->nullable();       // Banner/cover
            $table->text('description')->nullable();
            $table->string('tagline')->nullable();           // "Nyaman & Terpercaya"

            // Kontak
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();

            // Alamat kantor pusat
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();

            // Rating & statistik
            $table->decimal('rating', 3, 2)->default(0.00);
            $table->unsignedInteger('total_reviews')->default(0);
            $table->unsignedInteger('total_trips')->default(0);

            // Status
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);  // Verified PO

            // Multi-PO marketplace: siapa owner PO ini
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pos');
    }
};
