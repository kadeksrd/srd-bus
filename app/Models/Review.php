<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
 
class Review extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'booking_id',
        'user_id',
        'po_id',
        'schedule_id',
        'rating',
        'rating_ketepatan',
        'rating_kebersihan',
        'rating_pelayanan',
        'rating_kenyamanan',
        'comment',
        'images',
        'is_approved',
        'approved_at',
        'rejected_reason',
    ];
 
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'images' => 'array',
        'is_approved' => 'boolean',
        'approved_at' => 'datetime',
    ];
 
    /**
     * Get the booking that owns the review.
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
 
    /**
     * Get the user that owns the review.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
 
    /**
     * Get the PO that owns the review.
     */
    public function po(): BelongsTo
    {
        return $this->belongsTo(Po::class);
    }
 
    /**
     * Get the schedule that owns the review.
     */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}
