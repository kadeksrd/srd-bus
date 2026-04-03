<?php

namespace App\Models;

use App\Enums\TicketStatus;
use App\Helpers\Rupiah;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code', 'user_id', 'schedule_id', 'po_id',
        'travel_date', 'departure_time', 'arrival_time', 'arrival_day_offset',
        'boarding_point_id', 'drop_point_id',
        'passenger_count', 'seat_numbers',
        'subtotal', 'service_fee', 'discount', 'promo_code', 'total_amount',
        'contact_name', 'contact_phone', 'contact_email', 'contact_whatsapp',
        'status', 'expires_at', 'notes', 'admin_notes', 'source',
    ];

    protected $casts = [
        'travel_date'        => 'date',
        'arrival_day_offset' => 'integer',
        'passenger_count'    => 'integer',
        'seat_numbers'       => 'array',
        'subtotal'           => 'integer',
        'service_fee'        => 'integer',
        'discount'           => 'integer',
        'total_amount'       => 'integer',
        'status'             => TicketStatus::class,
        'expires_at'         => 'datetime',
    ];

    // ─── Relationships ──────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    public function po(): BelongsTo
    {
        return $this->belongsTo(Po::class);
    }

    public function originStop(): BelongsTo
    {
        return $this->belongsTo(Stop::class, 'origin_stop_id');
    }

    public function destinationStop(): BelongsTo
    {
        return $this->belongsTo(Stop::class, 'destination_stop_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(Agent::class);
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(TicketPassenger::class)->orderBy('sort_order');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    // ─── Scopes ────────────────────────────────────────────

    public function scopePending($query)
    {
        return $query->where('status', TicketStatus::Pending);
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', TicketStatus::Confirmed);
    }

    public function scopeExpired($query)
    {
        return $query->where('status', TicketStatus::Pending)
                     ->where('expires_at', '<', now());
    }

    // ─── Accessors ─────────────────────────────────────────

    public function getFormattedTotalAttribute(): string
    {
        return Rupiah::format($this->total_amount);
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return Rupiah::format($this->subtotal);
    }

    public function getFormattedServiceFeeAttribute(): string
    {
        return Rupiah::format($this->service_fee);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->status === TicketStatus::Pending
            && $this->expires_at->isPast();
    }

    public function getSeatsLabelAttribute(): string
    {
        return implode(', ', $this->seat_numbers ?? []);
    }

    public function getTravelDateFormattedAttribute(): string
    {
        return $this->travel_date->locale('id')->translatedFormat('l, d F Y');
    }

    // ─── Actions ───────────────────────────────────────────

    public function markAsConfirmed(): void
    {
        $this->update(['status' => TicketStatus::Confirmed]);

        // Update kursi menjadi booked
        ScheduleSeat::where('schedule_id', $this->schedule_id)
            ->where('travel_date', $this->travel_date)
            ->whereIn('seat_number', $this->seat_numbers)
            ->update(['status' => 'booked']);
    }

    public function markAsCancelled(? string $reason = null): void
    {
        $this->update([
            'status'      => TicketStatus::Cancelled,
            'admin_notes' => $reason,
        ]);

        // Bebaskan kursi
        ScheduleSeat::where('schedule_id', $this->schedule_id)
            ->where('travel_date', $this->travel_date)
            ->whereIn('seat_number', $this->seat_numbers)
            ->update(['status' => 'available']);

        // Hapus seat holds
        SeatHold::whereIn('seat_number', $this->seat_numbers)
            ->where('schedule_id', $this->schedule_id)
            ->where('travel_date', $this->travel_date)
            ->delete();
    }

    public function markAsExpired(): void
    {
        $this->update(['status' => TicketStatus::Expired]);
        $this->markAsCancelled('Tiket kadaluarsa - tidak ada pembayaran');
    }
}
