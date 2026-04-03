<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('origin_stop_id')->constrained('stops');
            $table->foreignId('destination_stop_id')->constrained('stops');
            $table->decimal('price', 12, 2);
            $table->timestamps();

            $table->unique(['schedule_id', 'origin_stop_id', 'destination_stop_id'], 'sch_prices_unique_segment');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_prices');
    }
};
