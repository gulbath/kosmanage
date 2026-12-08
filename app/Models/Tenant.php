<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Tenant extends Model
{
    use HasFactory;

    protected $table = 'tenants';

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'emergency_contact',
        'identity_card',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function occupancies(): HasMany
    {
        return $this->hasMany(Occupancy::class, 'user_id', 'user_id');
    }

    public function activeOccupancy(): HasOne
    {
        return $this->hasOne(Occupancy::class, 'user_id', 'user_id')
            ->where('status', 'active');
    }
}