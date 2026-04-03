<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('route_stops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained()->cascadeOnDelete();
            $table->foreignId('stop_id')->constrained();
            $table->unsignedSmallInteger('stop_order'); // order of stop in the route
            $table->boolean('is_boarding')->default(true);
            $table->boolean('is_dropoff')->default(true);
            $table->timestamps();

            $table->unique(['route_id', 'stop_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_stops');
    }
};
