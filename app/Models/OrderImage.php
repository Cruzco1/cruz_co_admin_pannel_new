<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderImage extends Model
{
    protected $fillable = ['order_id', 'image'];

    protected $casts = [
        'order_id' => 'integer',
        'image' => 'string',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
