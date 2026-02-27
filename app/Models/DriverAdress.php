<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverAdress extends Model
{
    protected $fillable = ['driver_id', 'address', 'city', 'apartment', 'state', 'country', 'zip_code', 'lat', 'lng'];

    protected $casts = [
        'driver_id' => 'integer',
        'address' => 'string',
        'apartment' => 'string',
        'city' => 'string',
        'state' => 'string',
        'lat' => 'string',
        'lng' => 'string',
        'country' => 'string',
        'zip_code' => 'string',
    ];

    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }
}
