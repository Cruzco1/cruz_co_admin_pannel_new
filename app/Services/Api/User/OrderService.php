<?php

namespace App\Services\Api\User;

use App\Models\Order;
use App\Http\Controllers\Controller;
use App\Helper\FirebaseNotificationHelper;
use App\Models\OrderImage;
use App\Models\UserCard;

class OrderService extends Controller
{

    public function executesPlaceOrder($request)
    {
        $card = UserCard::where('id', $request->card_id)->first();
        
        $order =  new Order();
        $order->user_id = auth()->user()->id;
        $order->vehicle_id = $request->vehicle_id;
        $order->pickup_address = $request->pickup_address;
        $order->pickup_lat = $request->pickup_lat;
        $order->pickup_long = $request->pickup_long;
        $order->pickup_contact_phone = $request->pickup_contact_phone;
        $order->pickup_notes = $request->pickup_notes;
        $order->pickup_person = $request->pickup_personal;
        $order->delivery_address = $request->delivery_address;
        $order->delivery_lat = $request->delivery_lat;
        $order->delivery_long = $request->delivery_long;
        $order->delivery_contact_phone = $request->delivery_contact_phone;
        $order->delivery_person = $request->delivery_personal;
        $order->total = $request->total;
        $order->sub_total = $request->sub_total;
        $order->service_fee = $request->service_fee;
        $order->scheduled_at = now();
        $order->qty = $request->qty;
        $order->weight = $request->weight;
        $order->category_id = $request->category_id;
        $order->instruction = $request->instruction;
        $order->status = 'pending';
        $order->save();

        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
        $paymentIntent = \Stripe\PaymentIntent::create([
            'amount' => $request->total * 100,
            'currency' => 'usd',
            'customer' => auth()->user()->stripe_customer_id,
            'payment_method' => $card->payment_id, // chosen card
            'off_session' => true,
            'confirm' => true,
            'metadata' => [
                'order_id' => $order->id
            ],
        ]);
        
            // Optionally calculate restaurant earning        
        $order->payment()->create(
            [
                'sub_total' => $request->sub_total,
                'total' => $request->total,
                'transaction_id' => $paymentIntent->id,
                'payment_mode' => 'card',
                'driver_payment' => 'pending',
            ]
        );

        if ($request->hasFile('order_image')) {
            foreach ($request->file('order_image') as $image) {
                $imagePath = uploadFile($image, 'order_image');

                $driverVehicleImages = new OrderImage();
                $driverVehicleImages->order_id = $order->id;
                $driverVehicleImages->image = $imagePath;
                $driverVehicleImages->save();
            }
        }

        // Notification to user 
        $body = 'Your order is place successfully!';
        $title = 'Place Order';
        $type = 'user';
        $device_token = $order->user->device_token;
        FirebaseNotificationHelper::sendFcmNotifications($body, $title, $device_token);

        // save notification in db
        FirebaseNotificationHelper::saveNotification(auth()->user()->id, null,$type, $title, $body);


        return $this->successResponse($order, 'order place successfully.');
        
    }

    public function executesOrderList($request)
    {
        $queryPending = Order::with('vehicle')
            ->where('user_id', auth()->id())
            ->whereNotIn('status', ['completed', 'cancelled']);

        $queryCompleted = Order::with('vehicle')
            ->where('user_id', auth()->id())
            ->whereIn('status', ['completed', 'cancelled']);

        // ✅ If "id" exists in request, filter orders by id
        if ($request->filled('id')) {
            $queryPending->where('id', $request->id);
            $queryCompleted->where('id', $request->id);
        }

        $getPendingOrders = $queryPending->latest()->get();
        $getCompletedOrders = $queryCompleted->latest()->paginate(10);

        $data = [
            'new_orders'       => $getPendingOrders,
            'completed_orders' => $getCompletedOrders,
        ];

        return $this->successResponse($data, 'User orders.');
    }

    public function executesTrackOrder($id)
    {
        $getOrderDetail = Order::where('id', $id)->first();
        if ($getOrderDetail) {
            return $this->successResponse($getOrderDetail, 'Track Order.');
        }
    }

   
    public function executesSearchOrder($request)
    {
        $searchTerm = $request->input('search');

        $query = Order::with('vehicle')
            ->where('user_id', auth()->id())
            ->where(function ($q) use ($searchTerm) {
                $q->where('id', $searchTerm);
            });

        $orders = $query->latest()->get();

        return $this->successResponse($orders, 'Search Results.');
    }

}
