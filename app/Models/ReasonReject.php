<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReasonReject extends Model
{
    protected $table = 'reason_reject';
    protected $fillable = ['driver_id', 'user_id', 'reason', 'orderId'];

    protected $casts = [
        'reason_rejectable_id' => 'integer',
        'reason_rejectable_type' => 'string',
        'driver_id' => 'integer',
        'user_id' => 'integer',
        'reason' => 'string',
    ];



    public function drivers()
    {
        return $this->belongsTo(Driver::class);
    }

    public function driver()  // Changed to singular
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function order()  // Changed to singular
    {
        return $this->belongsTo(Order::class, 'reason_rejectable_id');
    }
}
