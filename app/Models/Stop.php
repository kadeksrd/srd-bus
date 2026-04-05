<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Stop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'city_id', 'type', 'short_name', 'address', 'kecamatan', 'kabupaten_kota', 'provinsi', 'phone', 'latitude', 'longitude', 'is_active', 'sort_order'
    ];

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function routes(): BelongsToMany
    {
        return $this->belongsToMany(Route::class, 'route_stops')
            ->withPivot('stop_order', 'is_boarding', 'is_dropoff')
            ->orderByPivot('stop_order');
    }
}
