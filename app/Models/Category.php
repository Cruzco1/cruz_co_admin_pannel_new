<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'image',
        'description',
        'status'
    ];


    protected $casts = [
        'name' => 'string',
        'image' => 'string',
        'description' => 'string',
        'status'=>'boolean',
    ];

}
