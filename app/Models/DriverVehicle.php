<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverVehicle extends Model
{
    protected $fillable = [
        'driver_id',
        'vehicle_id',
        'vehicle_number',
        'vehicle_category_id'
    ];

    protected $casts = [
        'driver_id' => 'integer',
        'vehicle_id' => 'integer',
        'vehicle_number' => 'string',
        'vehicle_category_id' => 'integer'
    ];

    public function drivers()
    {
        return $this->hasMany(Driver::class);
    }

    public function vehicleImages()
    {
        return $this->hasMany(DriverVehicleImages::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class); 
    }

}

