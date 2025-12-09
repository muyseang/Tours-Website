<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    protected $fillable = [
        'tour_id',
        'booking_id',
        'customer_name',
        'customer_email',
        'rating',
        'comment',
        'is_verified',
        'is_published',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_published' => 'boolean',
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
