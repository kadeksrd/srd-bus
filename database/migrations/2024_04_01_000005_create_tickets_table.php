<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('po_id')->nullable()->constrained();
            
            $table->date('travel_date');
            $table->time('departure_time');
            $table->time('arrival_time');
            $table->unsignedTinyInteger('arrival_day_offset')->default(0);
            
            $table->foreignId('boarding_point_id')->constrained('stops');
            $table->foreignId('drop_point_id')->constrained('stops');
            
            $table->foreignId('agent_id')->nullable()->constrained();
            $table->foreignId('user_id')->nullable()->constrained();

            // Contact Info
            $table->string('contact_name')->nullable();
            $table->string('contact_phone')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_whatsapp')->nullable();

            // Stats
            $table->unsignedTinyInteger('passenger_count')->default(1);
            $table->json('seat_numbers')->nullable();

            // Financial
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('service_fee', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0);
            $table->string('promo_code')->nullable();
            $table->decimal('total_amount', 15, 2)->default(0);

            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'expired', 'completed'])->default('pending');
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();
            $table->string('source')->default('web');
            $table->dateTime('expires_at')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
