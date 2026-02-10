<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FruitBatch extends Model
{
    protected $primaryKey = 'batch_id';

    protected $fillable = [
        'farm_id',
        'fruit_type_id',
        'batch_code',
        'harvest_date',
        'quantity_kg',
        'price_per_kg', // ← Must be here
        'status',
    ];

    protected $casts = [
        'harvest_date' => 'date',
        'quantity_kg' => 'decimal:2',
        'price_per_kg' => 'decimal:2',
    ];

    public function farm(): BelongsTo
    {
        return $this->belongsTo(Farm::class, 'farm_id', 'farm_id');
    }

    public function fruitType(): BelongsTo
    {
        return $this->belongsTo(FruitType::class, 'fruit_type_id', 'fruit_type_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(FruitImage::class, 'batch_id', 'batch_id');
    }

    public function qualityGrades(): HasMany
    {
        return $this->hasMany(QualityGrade::class, 'batch_id', 'batch_id');
    }

    public function productListing(): HasOne
    {
        return $this->hasOne(ProductListing::class, 'batch_id', 'batch_id');
    }

    public function inventoryRecord(): HasOne
    {
        return $this->hasOne(InventoryRecord::class, 'batch_id', 'batch_id');
    }
}