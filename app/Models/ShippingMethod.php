<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShippingMethod extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'code',
        'description',
        'type',
        'cost',
        'minimum_order_amount',
        'estimated_days',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'cost' => 'decimal:2',
        'minimum_order_amount' => 'decimal:2',
        'estimated_days' => 'integer',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function calculateCost(float $orderAmount = 0): float
    {
        if ($this->type === 'free' && $this->minimum_order_amount) {
            return $orderAmount >= $this->minimum_order_amount ? 0 : $this->cost;
        }

        if ($this->type === 'free') {
            return 0;
        }

        return $this->cost;
    }
}
