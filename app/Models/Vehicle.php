<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = ['name' , 'logo'];

    protected $casts = [
        'name' => 'string',
        'logo' => 'string'
    ];

    public function fare()
    {
        return $this->hasOne(VehicleFare::class, 'vehicle_id');
    }
}
