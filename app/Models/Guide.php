<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guide extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'bio',
        'photo',
        'languages',
        'is_certified',
        'is_active',
    ];

    protected $casts = [
        'languages' => 'array',
        'is_certified' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
