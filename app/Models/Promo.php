<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Promo extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'description',
        'banner_image',
        'discount_type',
        'discount_value',
        'max_discount',
        'min_purchase',
        'quota',
        'quota_per_user',
        'used_count',
        'po_id',
        'applicable_routes',
        'applicable_bus_classes',
        'valid_from',
        'valid_until',
        'is_active',
    ];
 
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'applicable_routes' => 'array',
        'applicable_bus_classes' => 'array',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
    ];
 
    /**
     * Get the PO that owns the promo.
     */
    public function po(): BelongsTo
    {
        return $this->belongsTo(Po::class);
    }
 
    /**
     * Get the usages for the promo.
     */
    public function usages(): HasMany
    {
        return $this->hasMany(PromoUsage::class);
    }
}
