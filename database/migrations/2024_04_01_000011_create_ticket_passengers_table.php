<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->enum('gender', ['male', 'female']);
            $table->string('id_type')->default('ktp');
            $table->string('id_number')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            
            $table->string('seat_number');
            $table->foreignId('schedule_seat_id')->nullable()->constrained('seats')->nullOnDelete();
            $table->decimal('seat_price', 15, 2)->default(0);
            
            $table->enum('passenger_type', ['adult', 'child'])->default('adult');
            $table->unsignedTinyInteger('sort_order')->default(0);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_passengers');
    }
};
