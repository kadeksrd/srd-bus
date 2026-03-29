<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Po extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pos';

    protected $fillable = [
        'name', 'slug', 'code', 'logo', 'cover_image',
        'description', 'tagline', 'phone', 'whatsapp',
        'email', 'website', 'address', 'city', 'province',
        'rating', 'total_reviews', 'total_trips',
        'is_active', 'is_verified', 'user_id',
    ];

    protected $casts = [
        'rating'        => 'float',
        'is_active'     => 'boolean',
        'is_verified'   => 'boolean',
        'total_reviews' => 'integer',
        'total_trips'   => 'integer',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function buses(): HasMany
    {
        return $this->hasMany(Bus::class);
    }

    public function routes(): HasMany
    {
        return $this->hasMany(Route::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function boardingPoints(): HasMany
    {
        return $this->hasMany(BoardingPoint::class);
    }

    public function dropPoints(): HasMany
    {
        return $this->hasMany(DropPoint::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    // ─── Accessors ─────────────────────────────────────────

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return asset('images/po-placeholder.png');
    }

    public function getCoverUrlAttribute(): string
    {
        if ($this->cover_image) {
            return asset('storage/' . $this->cover_image);
        }
        return asset('images/bus-cover-default.jpg');
    }

    public function getFormattedRatingAttribute(): string
    {
        return number_format($this->rating, 1);
    }

    // ─── Helpers ───────────────────────────────────────────

    public function recalculateRating(): void
    {
        $avg = $this->reviews()
            ->where('is_approved', true)
            ->avg('rating');

        $count = $this->reviews()
            ->where('is_approved', true)
            ->count();

        $this->update([
            'rating'        => round($avg ?? 0, 2),
            'total_reviews' => $count,
        ]);
    }
}
