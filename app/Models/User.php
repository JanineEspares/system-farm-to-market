<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $primaryKey = 'user_id';

    protected $fillable = [
        'username',
        'email',
        'password',
        'role_id',
        'is_verified',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    // Relationships
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    public function farmerProfile(): HasOne
    {
        return $this->hasOne(FarmerProfile::class, 'user_id', 'user_id');
    }

    public function buyerProfile(): HasOne
    {
        return $this->hasOne(BuyerProfile::class, 'user_id', 'user_id');
    }

    // Helper methods
    public function isFarmer(): bool
    {
        return $this->role->role_name === 'farmer';
    }

    public function isBuyer(): bool
    {
        return $this->role->role_name === 'buyer';
    }

    public function isAdmin(): bool
    {
        return $this->role->role_name === 'admin';
    }
}
