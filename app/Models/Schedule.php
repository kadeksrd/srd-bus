<?php

namespace App\Models;

use App\Helpers\Rupiah;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Carbon\Carbon;

class Schedule extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'route_id', 'bus_id', 'po_id', 'slug', 'driver_name',
        'departure_time', 'arrival_time', 'arrival_day_offset',
        'duration_minutes', 'base_price', 'child_price',
        'operate_days', 'facilities', 'po_schedule_code',
        'total_seats', 'available_seats', 'is_active', 'notes',
    ];

    protected $casts = [
        'arrival_day_offset' => 'integer',
        'duration_minutes'   => 'integer',
        'base_price'         => 'integer',
        'child_price'        => 'integer',
        'operate_days'       => 'array',
        'facilities'         => 'array',
        'total_seats'        => 'integer',
        'available_seats'    => 'integer',
        'is_active'          => 'boolean',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function route(): BelongsTo
    {
        return $this->belongsTo(Route::class);
    }

    public function bus(): BelongsTo
    {
        return $this->belongsTo(Bus::class);
    }

    public function po(): BelongsTo
    {
        return $this->belongsTo(Po::class);
    }

    public function boardingPoints(): BelongsToMany
    {
        return $this->belongsToMany(Stop::class, 'route_stops', 'route_id', 'stop_id', 'route_id', 'id')
            ->wherePivot('is_boarding', true)
            ->withPivot('stop_order')
            ->orderByPivot('stop_order');
    }

    public function dropPoints(): BelongsToMany
    {
        return $this->belongsToMany(Stop::class, 'route_stops', 'route_id', 'stop_id', 'route_id', 'id')
            ->wherePivot('is_dropoff', true)
            ->withPivot('stop_order')
            ->orderByPivot('stop_order');
    }

    public function stopPrices(): HasMany
    {
        return $this->hasMany(SchedulePrice::class);
    }

    public function routeStops(): HasMany
    {
        return $this->hasMany(RouteStop::class, 'route_id', 'route_id')
            ->orderBy('stop_order');
    }

    public function seats(): HasMany
    {
        return $this->hasMany(ScheduleSeat::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForDate($query, Carbon|string $date)
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);
        $dayOfWeek = $date->dayOfWeek; // 0=Sun, 6=Sat

        return $query->where(function ($q) use ($dayOfWeek) {
            $q->whereNull('operate_days')
              ->orWhereJsonContains('operate_days', $dayOfWeek);
        });
    }

    public function scopeForRoute($query, int $originCityId, int $destinationCityId)
    {
        return $query->whereHas('route', function ($q) use ($originCityId, $destinationCityId) {
            $q->where('origin_city_id', $originCityId)
              ->where('destination_city_id', $destinationCityId);
        });
    }

    // ─── Accessors ─────────────────────────────────────────

    public function getFormattedDepartureTimeAttribute(): string
    {
        return Carbon::parse($this->departure_time)->format('H:i');
    }

    public function getFormattedArrivalTimeAttribute(): string
    {
        return Carbon::parse($this->arrival_time)->format('H:i');
    }

    public function getFormattedDurationAttribute(): string
    {
        $hours   = intdiv($this->duration_minutes, 60);
        $minutes = $this->duration_minutes % 60;

        if ($minutes === 0) {
            return "{$hours} jam";
        }

        return "{$hours} jam {$minutes} menit";
    }

    public function getFormattedPriceAttribute(): string
    {
        return Rupiah::format($this->base_price);
    }

    public function getArrivalDayLabelAttribute(): string
    {
        return match($this->arrival_day_offset) {
            0 => '',
            1 => '+1 hari',
            2 => '+2 hari',
            default => "+{$this->arrival_day_offset} hari",
        };
    }

    // ─── Helpers ───────────────────────────────────────────

    /**
     * Cek apakah jadwal beroperasi pada tanggal tertentu
     */
    public function operatesOn(Carbon|string $date): bool
    {
        $date = $date instanceof Carbon ? $date : Carbon::parse($date);

        if (empty($this->operate_days)) {
            return true; // Setiap hari
        }

        return in_array($date->dayOfWeek, $this->operate_days);
    }

    /**
     * Hitung available seats untuk tanggal tertentu
     */
    public function getAvailableSeatsForDate(string $date): int
    {
        $booked = $this->seats()
            ->where('travel_date', $date)
            ->whereIn('status', ['booked', 'held'])
            ->count();

        return $this->total_seats - $booked;
    }

    /**
     * Get all facilities (merge dari bus + override jadwal)
     */
    public function getAllFacilities(): array
    {
        $busFacilities     = $this->bus?->facilities ?? [];
        $scheduleFacilities = $this->facilities ?? [];

        return array_unique(array_merge($busFacilities, $scheduleFacilities));
    }
}
