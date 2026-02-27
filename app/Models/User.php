<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**pass
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'email',
        'password',
        'date_of_birth',
        'stripe_customer_id',
        'stripe_account_id',
        'gender',
        'device_token',
        'phone',
        'image',
        'social_id',
        'apple_id',
        'type',
        'otp_code',
        'is_verified',
        'status'
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

     protected $casts = [
        'first_name' => 'string',
        'last_name' => 'string',
        'middle_name'=>'string',
        'phone' => 'string',
        'password'=>'string',
        'stripe_customer_id'=>'string',
        'stripe_account_id'=>'string',
        'gender'=>'string',
        'device_token'=>'string',
        'image'=>'string',
        'social_id'=>'string',
        'type'=>'string',
        'otp_code'=>'integer',
        'is_verified'=>'integer',
        'status' => 'boolean',
    ];


    public function scopeOfType($query, $type)
    {
        return $query->where('user_type', $type);
    }


    public function order()
    {
        return $this->hasMany(Order::class);
    }

    public function driver()
    {
        return $this->hasOne(Driver::class);
    }

    public function cancellation_reasons()
    {
        return $this->hasMany(CancellationReason::class);
    }

    public function address()
    {
        return $this->hasMany(Address::class);
    }
}
