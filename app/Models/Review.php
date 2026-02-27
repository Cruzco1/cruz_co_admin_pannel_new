<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'driver_id',
        'restaurant_id',
        'order_id',
        'driver_review',
        'restaurant_review',
        'driver_rating',
        'restaurant_rating',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'driver_id' => 'integer',
        'restaurant_id' => 'integer',
        'order_id' => 'integer',
        'driver_review' => 'string',
        'restaurant_review' => 'string',
        'driver_rating' => 'integer',
        'restaurant_rating' => 'integer',
    ];
}
