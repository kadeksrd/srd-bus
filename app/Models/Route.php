<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Route extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'po_id', 'origin_city_id', 'destination_city_id',
        'name', 'slug', 'duration_minutes', 'distance_km',
        'meta_title', 'meta_description', 'popularity', 'is_active',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'distance_km'      => 'integer',
        'popularity'       => 'integer',
        'is_active'        => 'boolean',
    ];

    public function po(): BelongsTo
    {
        return $this->belongsTo(Po::class);
    }

    public function originCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'origin_city_id');
    }

    public function destinationCity(): BelongsTo
    {
        return $this->belongsTo(City::class, 'destination_city_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getRouteNameAttribute(): string
    {
        return $this->originCity->name . ' → ' . $this->destinationCity->name;
    }

    /**
     * Generate SEO meta title otomatis jika tidak diset
     */
    public function getMetaTitleAttribute($value): string
    {
        if ($value) return $value;

        $origin = $this->originCity->name ?? '';
        $dest   = $this->destinationCity->name ?? '';
        $po     = $this->po->name ?? '';

        return "Tiket Bus {$origin} ke {$dest} - {$po} | SiPeTiket";
    }
}
