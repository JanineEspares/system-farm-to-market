<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FruitImage extends Model
{
    protected $primaryKey = 'image_id';
    public $timestamps = false;

    protected $fillable = [
        'batch_id',
        'image_path',
        'type',
    ];

    public function fruitBatch(): BelongsTo
    {
        return $this->belongsTo(FruitBatch::class, 'batch_id', 'batch_id');
    }
}
