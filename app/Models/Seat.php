<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Seat extends Model
{
    protected $fillable = [
        'schedule_id', 'travel_date', 'floor', 'row_number', 'column_label',
        'seat_number', 'type', 'position', 'is_ladies', 'price',
        'status', 'held_by_user_id', 'held_by_session', 'held_until', 'ticket_id',
    ];

    protected $casts = [
        'travel_date' => 'date',
        'floor'       => 'integer',
        'row'         => 'integer',
        'is_ladies'   => 'boolean',
        'price'       => 'integer',
        'held_until'  => 'datetime',
    ];

    public function schedule(): BelongsTo { return $this->belongsTo(Schedule::class); }
    public function ticket(): BelongsTo  { return $this->belongsTo(Ticket::class); }
    public function heldBy(): BelongsTo   { return $this->belongsTo(User::class, 'held_by_user_id'); }

    public function isAvailable(): bool
    {
        if ($this->status === 'available') return true;
        if ($this->status === 'held' && $this->held_until && $this->held_until->isPast()) {
            return true;
        }
        return false;
    }

    public function isSelectable(): bool
    {
        return in_array($this->type, ['seat', 'bed']) && $this->isAvailable();
    }

    public function scopeForDate($query, string $date)
    {
        return $query->where('travel_date', $date);
    }

    public function scopeAvailable($query)
    {
        return $query->where(function ($q) {
            $q->where('status', 'available')
              ->orWhere(function ($q2) {
                  $q2->where('status', 'held')
                     ->where('held_until', '<', now());
              });
        });
    }
}
