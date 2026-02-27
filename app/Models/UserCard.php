<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCard extends Model
{
    protected $fillable = [
        'user_id',
        'payment_id',
        'card_no',
        'customer_account',
        'exp_month',
        'exp_year',
        'payment_type',
        'payment_icon',
        'default_card',
        
    ];   


    protected $casts = [
        'user_id'=>'integer',
        'payment_id'=>'string',
        'card_no'=>'integer',
        'customer_account'=>'string',
        'exp_month'=>'string',
        'exp_year'=>'string',
        'payment_type'=>'string',
        'payment_icon'=>'string',
        'default_card'=>'integer',

    ];
}
