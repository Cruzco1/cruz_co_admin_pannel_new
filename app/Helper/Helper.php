<?php

use App\Models\User;
use App\Models\Order;
use App\Models\Driver;
use GuzzleHttp\Client;
use App\Models\Restaurant;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;



// ============== upload Image File =================
if (!function_exists('uploadFile')) {
    function uploadFile($file, $path)
    {
        $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/'.$path), $fileName);
        $picture = 'uploads/'. $path . '/' . $fileName;
        return $picture;
    }
}

// ============== Create Notification =================
if (!function_exists('createNotification')) {
    function createNotification($notification_for= null , $from_user_id = null , $to_user_id = null , $title= null ,$description = null , $notification_type = null)
    {
       Notification::create([
        'notification_for' => $notification_for , 
        'from_user_id' => $from_user_id,
        'to_user_id' => $to_user_id , 
        'title' => $title,
        'description' => $description,
        'notification_type' => $notification_type,
       ]);
    }
}


// ================= Send FCM Notifications =======================
if (!function_exists('sendFcmNotification')) {
    function sendFcmNotification($notification_for= null , $from_user_id = null , $to_user_id = null , $title= null ,$description = null , $notification_type = null)
    {
       Notification::create([
        'notification_for' => $notification_for , 
        'from_user_id' => $from_user_id,
        'to_user_id' => $to_user_id , 
        'title' => $title,
        'description' => $description,
        'notification_type' => $notification_type,
       ]);
    }
}


// ================= Calculate distance =======================
if (!function_exists('calculateDistance')) {
    
    function getDistance($lat1, $lon1, $lat2, $lon2, $unit="k") {
        
    
      $theta = $lon1 - $lon2;
      $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
       $dist = acos($dist);
       $dist = rad2deg($dist);
      $miles = $dist * 60 * 1.1515;
      $unit = strtoupper($unit);

        if ($unit == "K") {
        return ($miles * 1.609344);
            } else if ($unit == "N") {
            return ($miles * 0.8684);
            } else {
            return $miles;
            }
    }
}


// ================= get Current Driver =======================
if (!function_exists('getCurrentDriver')) {
    
    function getCurrentDriver() {
       return Driver::where('user_id' , auth()->user()->id)->first();
    }
}


// ================= get Order Time =======================
if (!function_exists('getOrderTime')) {

    function getTravelTime($request , $order)
{
    $origin = $request->lat . ',' . $request->lng;
    $destination = $order->delivery_lat . ',' . $order->delivery_long; // make sure you use correct fields
    $apiKey = env('GOOGLE_MAP_KEY');

    $client = new \GuzzleHttp\Client();

    $url = 'https://maps.googleapis.com/maps/api/distancematrix/json';

    $response = $client->request('GET', $url, [
        'query' => [
            'origins' => $origin,
            'destinations' => $destination,
            'mode' => 'driving',
            'units' => 'imperial', // miles
            'key' => $apiKey,
        ]
    ]);

    $body = json_decode($response->getBody(), true);

    if (
        isset($body['rows'][0]['elements'][0]['status']) &&
        $body['rows'][0]['elements'][0]['status'] === 'OK'
    ) {
        $durationInSeconds = $body['rows'][0]['elements'][0]['duration']['value'];
        $durationInMinutes = ceil($durationInSeconds / 60);

        return [
            'duration' => $durationInMinutes,
            'distance' => $body['rows'][0]['elements'][0]['distance']['text'],
        ];
    }

    return null;
}


}


// ================= get Ip =======================
if (!function_exists('getIp')) {

    function getIp()
    {
        return Request::ip();
    }

}


// ================= card images =======================
if (!function_exists('getCardImage')) {
    function getCardImage($brand)
    {
        $images = [
            'visa' => '/payment_methods/visa.jpg',
            'mastercard' => '/payment_methods/Mastercard-logo.png',
            'amex' => '/payment_methods/American.png',
            'discover' => '/payment_methods/Discover_Card.JPG',
            'jcb' => '/payment_methods/jcb.png',
            'diners_club' => '/payment_methods/dinners_club.png',
            'unionpay' => '/payment_methods/union_pay.png',
        ];
        return $images[strtolower($brand)] ?? $images['default'];
    }
}

// ================= send to connected account =======================
if (!function_exists('transferToConnectedAccounts')) {

    function transferToConnectedAccounts($id)
    {
        $order = Order::whereHas('payment', function ($query) {
            $query->where('driver_payment', 'pending');
        })
        ->with(['driver', 'payment'])
        ->where('status', 'completed')
        ->where('id', $id)
        ->first();

        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        try {
            $balance = $stripe->balance->retrieve();
            $availableBalance = $balance->available[0]->amount ?? 0;

            $driverAmount = round($order->payment->driver_amount * 100);

            $driver = $order->driver ? Driver::with('user')->find($order->driver_id) : null;

            

            // Transfer to Driver
            if ($availableBalance >= $driverAmount && 
                $order->payment->driver_payment === 'pending' &&
                $driver && $driver->user->stripe_account_id) {
                
                $transfer = $stripe->transfers->create([
                    'amount' => $driverAmount,
                    'currency' => 'usd',
                    'destination' => $driver->user->stripe_account_id,
                    'transfer_group' => 'ORDER_' . $order->id,
                    'metadata' => [
                        'order_id' => $order->id,
                        'type' => 'driver_payment',
                    ]
                ]);

                $order->payment->update([
                    'driver_payment' => 'paid',
                    'driver_transaction_id' => $transfer->id
                ]);
                
                Log::info("Driver payment transferred for order #{$order->id}");
            }

        } catch (\Exception $e) {
            Log::error("Transfer failed for order #{$order->id}: " . $e->getMessage());
        }
        
    }

}