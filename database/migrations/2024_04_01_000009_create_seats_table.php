<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->date('travel_date');

            // Physical location
            $table->unsignedTinyInteger('floor')->default(1);        // 1 or 2
            $table->unsignedTinyInteger('row_number');
            $table->string('column_label', 2);                       // A, B, C, D
            $table->string('seat_number', 10);                       // 1A, 1B, 2A etc.

            // Seat type
            $table->enum('type', ['seat', 'bed']);                   // seat or sleeper bed
            $table->enum('position', ['upper', 'lower', 'none'])
                  ->default('none');                                  // for beds: upper/lower
            $table->boolean('is_ladies')->default(false);

            // Pricing
            $table->unsignedInteger('price');

            // Status
            $table->enum('status', [
                'available',
                'booked',
                'held',      // temporarily locked during checkout
                'ladies',    // ladies-only
                'disabled',  // broken / reserved
            ])->default('available');

            // Metadata
            $table->foreignId('ticket_id')->nullable()
                  ->constrained()->nullOnDelete();
            $table->foreignId('held_by_user_id')->nullable()
                  ->constrained('users')->nullOnDelete();
            $table->string('held_by_session')->nullable();
            $table->timestamp('held_until')->nullable();

            $table->timestamps();

            // Compound unique: one seat per schedule+date
            $table->unique(['schedule_id', 'travel_date', 'seat_number']);

            // Indexes for fast queries
            $table->index(['schedule_id', 'travel_date', 'status']);
            $table->index(['schedule_id', 'travel_date', 'floor']);
            $table->index('held_until');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};
