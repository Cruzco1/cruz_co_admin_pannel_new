<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverHistory extends Model
{
     protected $fillable=['driver_id','driver_earning','order_no','admin_earning'];

     protected $casts = [
    'driver_id' => 'integer',
    'driver_earning' => 'float',
    'order_no' => 'string',
    'admin_earning' => 'float',
    'payout_amount' => 'float',
    'transaction_id' => 'string',
    'status' => 'string',
];


    public function driver(){
    	return $this->belongsTo(Driver::class);
    }
}
