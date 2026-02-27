<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderProofImage extends Model
{
    protected $fillable = ['order_id', 'image'];

    protected $casts = [
        'order_id' => 'integer',
        'image' => 'string',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
