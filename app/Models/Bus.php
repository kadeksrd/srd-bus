<?php
// ============================================================
// app/Models/Bus.php
// ============================================================
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bus extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'po_id', 'bus_type_id', 'name', 'number_plate', 'number_plate_rear',
        'chassis_number', 'engine_number', 'manufacture_year',
        'brand', 'model', 'facilities', 'images', 'total_seats', 'status', 'notes',
    ];

    protected $casts = [
        'facilities'  => 'array',
        'images'      => 'array',
        'total_seats' => 'integer',
    ];

    public function po(): BelongsTo          { return $this->belongsTo(Po::class); }
    public function busType(): BelongsTo     { return $this->belongsTo(BusType::class); }
    public function schedules(): HasMany     { return $this->hasMany(Schedule::class); }

    public function scopeActive($query)      { return $query->where('status', 'active'); }

    public function getFacilityLabels(): array
    {
        $all = config('sipetik.facilities', []);
        return collect($this->facilities ?? [])
            ->map(fn ($key) => $all[$key]['label'] ?? $key)
            ->toArray();
    }
}
