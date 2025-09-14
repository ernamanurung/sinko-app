<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'unit',
        'price',
        'stock',
        'min_stock',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2'
    ];

    /**
     * Get the production plans for this product.
     */
    public function productionPlans(): HasMany
    {
        return $this->hasMany(ProductionPlan::class);
    }

    /**
     * Get the production orders for this product.
     */
    public function productionOrders(): HasMany
    {
        return $this->hasMany(ProductionOrder::class);
    }
}
