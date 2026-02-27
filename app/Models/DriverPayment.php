<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverPayment extends Model
{
    protected $fillable = [
        'driver_id',
        'payout_amount',
        'transaction_id',
        'status',
    ];

    protected $casts = [
        'driver_id' => 'integer',
        'driver_earning' => 'float',
        'order_no' => 'string',
        'admin_earning' => 'float',
        'payout_amount' => 'float',
        'transaction_id' => 'string',
        'status' => 'string',
    ];



    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
