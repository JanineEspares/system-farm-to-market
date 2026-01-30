<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FarmerProfile extends Model
{
    protected $primaryKey = 'farmer_id';

    protected $fillable = [
        'user_id',
        'full_name',
        'contact_number',
        'address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function farms(): HasMany
    {
        return $this->hasMany(Farm::class, 'farmer_id', 'farmer_id');
    }
}
