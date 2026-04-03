<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketPassenger extends Model
{
    protected $fillable = [
        'ticket_id', 'name', 'id_type', 'id_number',
        'gender', 'birth_date', 'phone', 'email',
        'seat_number', 'schedule_seat_id', 'seat_price',
        'passenger_type', 'sort_order',
    ];

    protected $casts = [
        'birth_date'  => 'date',
        'seat_price'  => 'integer',
        'sort_order'  => 'integer',
    ];

    public function ticket(): BelongsTo       { return $this->belongsTo(Ticket::class); }
    public function scheduleSeat(): BelongsTo  { return $this->belongsTo(ScheduleSeat::class); }

    public function getGenderLabelAttribute(): string
    {
        return $this->gender === 'male' ? 'Laki-laki' : 'Perempuan';
    }
}
