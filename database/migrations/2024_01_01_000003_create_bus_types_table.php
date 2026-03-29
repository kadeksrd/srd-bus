<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /**
         * TIPE BUS
         * Mendefinisikan kelas/tipe armada bus Indonesia.
         * Setiap tipe punya layout kursi berbeda.
         */
        Schema::create('bus_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // Sleeper, Executive, Bisnis
            $table->string('slug')->unique();
            $table->string('class');                      // BusClass enum value
            $table->text('description')->nullable();
            $table->string('icon')->nullable();           // SVG icon name

            // Layout kursi
            $table->unsignedTinyInteger('total_seats');  // Total kursi
            $table->unsignedTinyInteger('rows');         // Jumlah baris
            $table->unsignedTinyInteger('cols');         // Jumlah kolom (2+1, 2+2)

            /**
             * Layout JSON — mendefinisikan denah kursi
             * Format:
             * {
             *   "decks": 1,        // 1 atau 2 (double deck)
             *   "layout": "2-1",   // format kolom (2 kiri, 1 kanan)
             *   "rows": 12,
             *   "seats": [
             *     {"row": 1, "col": "A", "type": "sleeper", "side": "left"},
             *     ...
             *   ]
             * }
             */
            $table->json('layout_config');

            // Apakah ini bus double deck
            $table->boolean('is_double_deck')->default(false);

            // Urutan tampil
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bus_types');
    }
};
