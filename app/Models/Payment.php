<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{

    protected $fillable = [
        'paymentable_id',
        'paymentable_type',

        'sub_total',
        'delivery_charges',
        'discount',
        'admin_commission',
        'driver_amount',
        'driver_transaction_fee',
        'total',
        'driver_earning',
        'driver_tip',

        'payment_mode',
        'payment_status',

        'payout_amount',
        'provider_id',
        'transaction_id',

        'status',
        'driver_payment',
        'driver_transaction_id',

        'service',
        'tax',
        'refund_id',
        'refund_amount',
        'refund_status',
        'invoice_id', // New field for invoice ID
    ];

    protected $casts = [
        'paymentable_id' => 'integer',
        'paymentable_type' => 'string',

        'sub_total' => 'float',
        'delivery_charges' => 'float',
        'discount' => 'float',
        'admin_commission' => 'float',
        'driver_amount'=>'float',
        'driver_transaction_fee'=>'float',
        'total' => 'float',
        'driver_earning' => 'float',
        'driver_tip' => 'float',

        'payment_mode' => 'string',
        'payment_status' => 'string',

        'payout_amount' => 'integer',
        'provider_id' => 'integer',
        'transaction_id' => 'string',
        'status' => 'string',
        'driver_payment' => 'string',
        'driver_transaction_id' => 'string',

        'service' => 'float',
        'tax' => 'float',
        'refund_id' => 'string',
        'refund_amount' => 'float',
        'refund_status' => 'string',
        'invoice_id' => 'string', // Cast for invoice ID
    ];


    public function paymentable()
    {
        return $this->morphTo();
    }
}
