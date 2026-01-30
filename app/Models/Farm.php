<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farm extends Model
{
    protected $primaryKey = 'farm_id';

    protected $fillable = [
        'farmer_id',
        'farm_name',
        'location',
    ];

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(FarmerProfile::class, 'farmer_id', 'farmer_id');
    }

    public function fruitBatches(): HasMany
    {
        return $this->hasMany(FruitBatch::class, 'farm_id', 'farm_id');
    }
}
