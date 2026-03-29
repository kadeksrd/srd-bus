<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BoardingPoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'city_id', 'po_id', 'name', 'slug', 'short_name', 'type',
        'address', 'kelurahan', 'kecamatan', 'kabupaten_kota', 'provinsi', 'kode_pos',
        'latitude', 'longitude', 'google_maps_url',
        'phone', 'whatsapp', 'contact_person',
        'open_time', 'close_time', 'operational_notes',
        'has_waiting_room', 'has_toilet', 'has_parking', 'has_musholla',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'latitude'         => 'float',
        'longitude'        => 'float',
        'has_waiting_room' => 'boolean',
        'has_toilet'       => 'boolean',
        'has_parking'      => 'boolean',
        'has_musholla'     => 'boolean',
        'is_active'        => 'boolean',
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function po(): BelongsTo
    {
        return $this->belongsTo(Po::class);
    }

    public function schedules(): BelongsToMany
    {
        return $this->belongsToMany(Schedule::class, 'schedule_boarding_points')
            ->withPivot('pickup_time', 'sort_order', 'is_active');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'pool'      => 'Pool PO',
            'agen'      => 'Agen',
            'terminal'  => 'Terminal',
            'rest_area' => 'Rest Area',
            default     => 'Lainnya',
        };
    }
}
