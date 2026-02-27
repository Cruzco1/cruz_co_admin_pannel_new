<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'name',
        'currency',
        'logo',
        'favicon',
        'privacy_policy',
        'terms_conditions',
        'radius',
        'firebase_api_key',
        'firebase_server_key',
        'firebase_database_url',
        'google_api_key',
        'google_store_link',
        'apple_store_link',
        'facebook_link',
        'twitter_link',
        'youtube_link',
        'instagram_link',
        'order_prefix',
        'service_fee'
    ];
}
