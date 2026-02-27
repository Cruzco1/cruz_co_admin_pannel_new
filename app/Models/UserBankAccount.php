<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserBankAccount extends Model
{
    protected $fillable = [
        'user_id',
        'bank_id_in_stripe',
        'last4',
        'bank_name',
        'status',
        'default'
    ];

    protected $casts =[
        'user_id' => 'integer',
        'bank_id_in_stripe'=>'string',
        'last4'=>'string',
        'bank_name'=>'string',
        'status'=>'string',
        'default'=>'boolean'
    ];
    
}
