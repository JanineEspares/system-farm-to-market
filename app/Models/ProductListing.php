<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductListing extends Model
{
    protected $primaryKey = 'product_id';
    public $timestamps = false;

    protected $fillable = [
        'batch_id',
        'price_per_kg',
        'available_quantity',
        'status',
    ];

    protected $casts = [
        'price_per_kg' => 'decimal:2',
        'available_quantity' => 'decimal:2',
    ];

    public function fruitBatch(): BelongsTo
    {
        return $this->belongsTo(FruitBatch::class, 'batch_id', 'batch_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'product_id', 'product_id');
    }
}
