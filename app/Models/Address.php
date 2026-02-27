<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'latitude',
        'longitude',
        'complete_address'
    ];

    protected $casts = [
        'user_id' => 'integer',
        'title' => 'string',
        'latitude' => 'string',
        'longitude' => 'string',
        'complete_address' => 'string',
    ];


}
