<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * KOTA/KABUPATEN
         * Daftar kota asal & tujuan rute bus Indonesia.
         * Mengikuti pembagian administratif Indonesia (provinsi).
         */
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->string('name');                    // Jakarta Pusat, Yogyakarta, Surabaya
            $table->string('slug')->unique();           // jakarta-pusat, yogyakarta
            $table->string('code', 10)->unique();       // JKT, YGY, SBY
            $table->string('province');                 // DKI Jakarta, Jawa Tengah
            $table->string('province_code', 5);        // 31, 33
            $table->string('timezone')->default('Asia/Jakarta');  // WIB/WITA/WIT

            // Koordinat untuk peta
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // Popularitas (untuk sorting di search)
            $table->unsignedInteger('popularity')->default(0);

            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cities');
    }
};
