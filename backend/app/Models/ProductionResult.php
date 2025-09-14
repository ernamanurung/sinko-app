<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionResult extends Model
{
    protected $fillable = [
        'production_order_id',
        'actual_quantity',
        'rejected_quantity',
        'good_quantity',
        'notes',
        'created_by'
    ];

    protected $casts = [
        'actual_quantity' => 'integer',
        'rejected_quantity' => 'integer',
        'good_quantity' => 'integer'
    ];

    /**
     * Get the production order that owns the result.
     */
    public function productionOrder(): BelongsTo
    {
        return $this->belongsTo(ProductionOrder::class);
    }

    /**
     * Get the user who created the result.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
