<?php

namespace App\Models;

use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Driver extends Model
{
    use Notifiable, HasApiTokens;
    use Authenticatable;
    protected $fillable = [
        'user_id',
        'front_licence_image',
        'back_licence_image',
        'insurance_image',
        'status',
    ];


    protected $casts = [
        'user_id' => 'integer',
        'front_licence_image' => 'string',
        'back_licence_image' => 'string',
        'insurance_image' => 'string',
        'status' => 'string',
    ];


    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driverAddress()
    {
        return $this->hasOne(DriverAdress::class);
    }

    public function driverVehicle()
    {
        return $this->hasOne(DriverVehicle::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function payouts()
    {
        return $this->hasMany(DriverPayment::class);
    }
    public function history()
    {
        return $this->hasMany(DriverHistory::class);
    }
    public function reject()
    {
        return $this->hasMany(ReasonReject::class);
    }
    public function payments()
    {
        return $this->hasMany(Payment::class, 'provider_id');
    }

    public function userBankAccount()
    {
        return $this->hasMany(UserBankAccount::class, 'user_id', 'user_id');
    }
}
