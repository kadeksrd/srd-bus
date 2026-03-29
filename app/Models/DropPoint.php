<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DropPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_id', 'po_id', 'name', 'slug', 'short_name', 'type',
        'address', 'kelurahan', 'kecamatan', 'kabupaten_kota', 'provinsi',
        'latitude', 'longitude', 'google_maps_url',
        'phone', 'whatsapp', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
        'is_active' => 'boolean',
    ];

    public function city(): BelongsTo     { return $this->belongsTo(City::class); }
    public function po(): BelongsTo       { return $this->belongsTo(Po::class); }

    public function schedules(): BelongsToMany
    {
        return $this->belongsToMany(Schedule::class, 'schedule_drop_points')
            ->withPivot('estimated_arrival_time', 'arrival_day_offset', 'sort_order');
    }

    public function scopeActive($query)   { return $query->where('is_active', true); }
}
