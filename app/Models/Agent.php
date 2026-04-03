<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Agent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'balance', 'commission_rate', 'phone', 'address', 'is_active'
    ];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function deposit(float $amount)
    {
        $this->increment('balance', $amount);
    }

    public function deduct(float $amount)
    {
        $this->decrement('balance', $amount);
    }
}
