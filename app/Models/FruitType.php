<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FruitType extends Model
{
    protected $primaryKey = 'fruit_type_id';

    protected $fillable = ['fruit_name'];

    public function fruitBatches(): HasMany
    {
        return $this->hasMany(FruitBatch::class, 'fruit_type_id', 'fruit_type_id');
    }
}
