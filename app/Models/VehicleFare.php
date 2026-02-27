<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VehicleFare extends Model
{
    protected $fillable = ['vehicle_id', 'base_fare', 'distance_unit', 'time_unit','driver_commission'];

    protected $casts = [
        'vehicle_id' => 'integer',
        'base_fare' => 'float',
        'distance_unit' => 'float',
        'time_unit' => 'float',
        'driver_commission' => 'float',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }
}
