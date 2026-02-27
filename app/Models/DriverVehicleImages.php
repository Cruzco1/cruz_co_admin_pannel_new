<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverVehicleImages extends Model
{
    protected $fillable = [
        'driver_id',
        'driver_vehicle_id',
        'vehicle_image',
    ];


    protected $casts = [
        'driver_id' => 'integer',
        'driver_vehicle_id' => 'integer',
        'vehicle_image' => 'string',
    ];

     public function drivers()
    {
        return $this->hasMany(Driver::class);
    }
}
