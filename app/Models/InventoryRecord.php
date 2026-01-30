<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryRecord extends Model
{
    protected $primaryKey = 'inventory_id';
    public $timestamps = false;

    protected $fillable = [
        'batch_id',
        'quantity_available',
        'source',
    ];

    protected $casts = [
        'quantity_available' => 'decimal:2',
    ];

    public function fruitBatch(): BelongsTo
    {
        return $this->belongsTo(FruitBatch::class, 'batch_id', 'batch_id');
    }
}
