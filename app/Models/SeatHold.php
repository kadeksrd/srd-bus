<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class SeatHold extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'schedule_seat_id',
        'schedule_id',
        'travel_date',
        'seat_number',
        'user_id',
        'session_id',
        'booking_id',
        'expires_at',
    ];
 
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'travel_date' => 'date',
        'expires_at' => 'datetime',
    ];
 
    /**
     * Get the schedule seat that is held.
     */
    public function scheduleSeat(): BelongsTo
    {
        return $this->belongsTo(ScheduleSeat::class);
    }
 
    /**
     * Get the schedule that owns the seat hold.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
 
    /**
     * Get the user that owns the seat hold.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    /**
     * Get the booking that owns the seat hold.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
