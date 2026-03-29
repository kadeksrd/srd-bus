<?php

namespace App\Models;

use App\Enums\SeatStatus;
use App\Enums\SeatType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleSeat extends Model
{
    protected $fillable = [
        'schedule_id', 'travel_date', 'seat_number', 'seat_type',
        'deck', 'row_number', 'col_label', 'price', 'status',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'row_number'  => 'integer',
        'price'       => 'integer',
        'status'      => SeatStatus::class,
        'seat_type'   => SeatType::class,
    ];

    public function schedule(): BelongsTo { return $this->belongsTo(Schedule::class); }

    public function scopeAvailable($query)
    {
        return $query->where('status', SeatStatus::Available);
    }

    public function scopeForDate($query, string $date)
    {
        return $query->where('travel_date', $date);
    }

    public function isSelectable(): bool
    {
        return $this->status->isSelectable();
    }
}
