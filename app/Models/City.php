<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'code', 'province', 'province_code',
        'timezone', 'latitude', 'longitude', 'popularity', 'is_active',
    ];

    protected $casts = [
        'latitude'   => 'float',
        'longitude'  => 'float',
        'popularity' => 'integer',
        'is_active'  => 'boolean',
    ];

    public function routesAsOrigin(): HasMany
    {
        return $this->hasMany(Route::class, 'origin_city_id');
    }

    public function routesAsDestination(): HasMany
    {
        return $this->hasMany(Route::class, 'destination_city_id');
    }

    public function boardingPoints(): HasMany
    {
        return $this->hasMany(BoardingPoint::class);
    }

    public function dropPoints(): HasMany
    {
        return $this->hasMany(DropPoint::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopePopular($query, int $limit = 10)
    {
        return $query->active()->orderByDesc('popularity')->limit($limit);
    }
}
