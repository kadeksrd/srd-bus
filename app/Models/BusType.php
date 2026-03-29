<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BusType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'class', 'description', 'icon',
        'total_seats', 'rows', 'cols', 'layout_config',
        'is_double_deck', 'sort_order', 'is_active',
    ];

    protected $casts = [
        'layout_config'  => 'array',
        'is_double_deck' => 'boolean',
        'is_active'      => 'boolean',
        'total_seats'    => 'integer',
        'rows'           => 'integer',
        'cols'           => 'integer',
    ];

    public function buses(): HasMany
    {
        return $this->hasMany(Bus::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
