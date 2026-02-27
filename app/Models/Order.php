<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'driver_id', 'vehicle_id', 'status', 'pickup_address', 'pickup_lat', 'pickup_long','pickup_contact_number','pickup_person','pickup_notes',
        'delivery_address', 'delivery_lat', 'delivery_long','delivery_contact_number','delivery_notes','delivery_person','sub_total','total','service_fee','scheduled_at', 'assigned_at', 'picked_at',
        'delivered_at', 'canceled_at','completed_at','qty','weight','category_id','payment_status','transaction_id','instruction','delivery_time',
        'delivery_distance'
    ];


    protected $casts = [
        'user_id' => 'integer',
        'driver_id' => 'integer',
        'vehicle_id' => 'integer',
        'status' => 'string',
        'pickup_address' => 'string',
        'pickup_lat' => 'string',
        'pickup_long' => 'string',
        'pickup_contact_number' => 'string',
        'pickup_notes' => 'string',
        'delivery_address' => 'string',
        'delivery_lat' => 'string',
        'delivery_long' => 'string',
        'delivery_contact_number' => 'string',
        'delivery_notes' => 'string',
        'total' => 'float',
        'sub_total' => 'float',
        'service_fee' => 'float',
        'scheduled_at' => 'datetime',
        'assigned_at' => 'datetime',
        'picked_at' => 'datetime',
        'delivered_at' => 'datetime',
        'canceled_at' => 'datetime',
        'completed_at' => 'datetime',
        'qty' => 'integer',
        'weight' => 'float',
        'category_id' => 'integer',
        'payment_status' => 'string',
        'transaction_id' => 'string',
        'instruction'=>'string',
        'delivery_time'=>'string',
        'delivery_distance'=>'string',
    ];


    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(OrderImage::class);
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function payment()
    {
        return $this->morphOne(Payment::class, 'paymentable');
    }
}
