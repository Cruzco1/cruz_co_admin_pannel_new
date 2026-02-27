<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = ['user_id','driver_id','type' , 'is_seen','title','body'];

    protected $casts= [
        'is_seen' => 'boolean',
        'user_id' => 'integer',
        'driver_id' => 'integer',
        'type' => 'string',
        'title' => 'string',
        'body' => 'string',
    ];
}
