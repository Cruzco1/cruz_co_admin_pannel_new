<?php

namespace App\Services\Api\Driver;

use App\Models\Order;
use App\Models\Driver;
use App\Http\Controllers\Controller;
use App\Helper\FirebaseNotificationHelper;
use App\Models\DriverVehicle;
use App\Models\VehicleFare;
use App\Models\OrderProofImage;
use Illuminate\Support\Facades\Http;

class OrderService extends Controller
{

    public function executeOrderDetail($request)
    {
        $order = Order::with('vehicle', 'images','category')->find($request->id);

        if (!$order) {
            return $this->notFound('Order not found.', 404);
        }

        $driver = getCurrentDriver();
        $driverVehicle = DriverVehicle::where('driver_id', $driver->id)->first();
        $vehicleFare = $driverVehicle
            ? VehicleFare::where('vehicle_id', $driverVehicle->vehicle_id)->first()
            : null;

        // ✅ Calculate driver and admin amount
        if ($vehicleFare) {
            $commissionPercentage = $vehicleFare->driver_commission ?? 0; // e.g. 20%
            $admin_amount = $order->total * ($commissionPercentage / 100);
            $driver_amount = $order->total - $admin_amount;
        } else {
            $driver_amount = $order->total;
        }

        // ✅ Add calculated values to order object
        $order->driver_amount = round($driver_amount, 2);

        // ✅ Calculate distance & duration using Google Maps API
        $apiKey = env('GOOGLE_MAP_KEY');
        $driverLat = $request->lat;
        $driverLng = $request->lng;
        $deliveryLat = $order->delivery_lat;
        $deliveryLng = $order->delivery_long;

        if ($driverLat && $driverLng && $deliveryLat && $deliveryLng) {
            $url = "https://maps.googleapis.com/maps/api/distancematrix/json"
                . "?origins={$driverLat},{$driverLng}"
                . "&destinations={$deliveryLat},{$deliveryLng}"
                . "&mode=driving&units=imperial&key={$apiKey}";

            $response = Http::get($url)->json();

            if (
                isset($response['rows'][0]['elements'][0]['status']) &&
                $response['rows'][0]['elements'][0]['status'] === 'OK'
            ) {
                $distanceMeters = $response['rows'][0]['elements'][0]['distance']['value'];
                $order->distance_miles = (float)round($distanceMeters / 1609.34, 2);
                $order->duration_text = $response['rows'][0]['elements'][0]['duration']['text'];
            } else {
                $order->distance_miles = null;
                $order->duration_text = null;
            }
        } else {
            $order->distance_miles = null;
            $order->duration_text = null;
        }

        return $this->successResponse($order, 'Order detail.');
    }

    public function executeUpdateOrder($request)
    {
        $order = Order::with('user')->find($request->order_id);
        if ($request) {

            $order->status = $request->status;

            if ($request->status == 'completed') {
                $order->completed_at = now();

                if ($request->hasFile('dropoff_order_image')) {
                    foreach ($request->hasFile('dropoff_order_image') as $images)
                        $imagePath = uploadFile($images->file('dropoff_order_image'), 'order_image');

                    $orderImage =  new OrderProofImage();
                    $orderImage->order_id = $order->id;
                    $orderImage->image = $imagePath;
                    $orderImage->save();
                }

                if ($order->payment) {
                    \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

                    $balance = \Stripe\Balance::retrieve();
                    $availableBalance = 0;

                    // Get total available balance in USD
                    foreach ($balance->available as $available) {
                        if ($available->currency === 'usd') {
                            $availableBalance = $available->amount / 100;
                        }
                    }

                    $driverEarning = $order->payment->driver_earning;

                    if ($availableBalance >= ($driverEarning)) {
                        $driver = Driver::with('user')->find($order->driver_id);

                        $transfers = \Stripe\Transfer::all(['limit' => 100]);

                        foreach ($transfers->autoPagingIterator() as $transfer) {
                            // Only consider transfers related to this restaurant or driver
                            if (
                                $transfer->destination !== $driver->user->stripe_account_id
                            ) {
                                continue;
                            }

                            $orderId = $transfer->metadata->order_id ?? null;

                            // Find order with unpaid status
                            $transferOrder = Order::whereHas('payment', function ($query) {
                                $query->where('driver_payment', 'pending');
                            })
                                ->where('status', 'completed')
                                ->where('id', $orderId)
                                ->first();

                            if (!$transferOrder) continue;

                            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

                            // DRIVER TRANSFER
                            $driver_transfer = $stripe->transfers->create([
                                'amount' => intval($transferOrder->payment->driver_earning * 100),
                                'currency' => 'usd',
                                'destination' => $driver->user->stripe_account_id,
                                'transfer_group' => 'ORDER_' . $orderId,
                                'metadata' => [
                                    'order_id' => $orderId,
                                    'driver_id' => $driver->id,
                                    'type' => 'driver_payment',
                                ],
                            ]);
                        }
                    }
                }

                // Notify user
                $body = 'Your order has been delivered successfully.';
                $title = 'Order Delivered';
                $device_token = $order->user->device_token;

                FirebaseNotificationHelper::sendFcmNotifications($body, $title, $device_token, $order->id, $order->restaurant_id);
                // save notification in db
                FirebaseNotificationHelper::saveNotification($order->user_id, null, 'user', $title, $body);
            } elseif ($request->status == 'picked_up') {
                $order->picked_at = now();

                // $body = "Your order has been picked up by the driver.";
                $body = 'Your order has been picked up by the driver.';
                $title = 'Order picked up';
                $device_token = $order->user->device_token;

                $d = FirebaseNotificationHelper::sendFcmNotifications($body, $title, $device_token, $order->id, $order->restaurant_id);

                // save notification in db
                FirebaseNotificationHelper::saveNotification($order->user_id, null, 'user', $title, $body);
            } elseif ($request->status == 'accepted') {
                $travel_time = getTravelTime($request, $order); // already an array, no ->getData()

                if ($travel_time) {
                    $order->delivery_time = $travel_time['duration'];
                    $order->delivery_distance = $travel_time['distance'];
                }
                $order->assigned_at = now();
                $order->driver_id = getCurrentDriver()->id;
                $order->status = 'accepted';

                $driverVehicle = DriverVehicle::where('driver_id', getCurrentDriver()->id)->first();
                $vehicleFare = VehicleFare::where('vehicle_id', $driverVehicle->vehicle_id)->first();

                if ($vehicleFare) {
                    // Calculate driver amount (total - commission)
                    $commissionPercentage = $vehicleFare->driver_commission; // e.g. 20
                    $admin_amount = $order->total * ($commissionPercentage / 100);

                    $driver_amount = $order->total - $admin_amount;

                    // Update payment with calculated driver amount
                    $order->payment()->update([
                        'admin_commission' => $admin_amount,
                        'driver_amount' => $driver_amount
                    ]);
                }

                $body = 'Your order has been Accepted by the driver.';
                $title = 'Order Accepted';
                $device_token = $order->user->device_token;
                $d = FirebaseNotificationHelper::sendFcmNotifications($body, $title, $device_token, $order->id, $order->restaurant_id);

                // save notification in db
                FirebaseNotificationHelper::saveNotification($order->user_id, null, 'user', $title, $body);
            } elseif ($request->status == 'dropped_off') {
                $order->delivered_at = now();
            }
            $order->save();
        }

        return $this->successResponse(null, 'Order status updated successfully.');
    }

    public function executeTrackOrder($id)
    {
        $order = Order::with('vehicle', 'images')->where('id', $id)->first();
        return $this->successResponse($order, 'Track Order Detail.');
    }

    // ============= driver order history =================
    public function executeOrderHistory($request)
    {
        $order_history = Order::with('vehicle', 'images','payment')->where('orders.status', 'completed')
            ->where('driver_id', getCurrentDriver()->id)
            ->orderby('id', 'desc')
            ->get();

        return $this->successResponse($order_history, 'order history.');
    }


    // ============= driver driver orders =================
    public function executeDriverOrders($request)
    {
        $driver = getCurrentDriver();

        $driverVehicle = DriverVehicle::where('driver_id', $driver->id)->first();
        $vehicleFare = VehicleFare::where('vehicle_id', $driverVehicle->vehicle_id)->first();

        // Driver current location (lat,lng must come from request)
        $driverLat = $request->lat;
        $driverLng = $request->lng;

        // Get all pending orders with same vehicle type
        $orders = Order::with('vehicle', 'images')
            ->where('status', 'pending')
            // ->where('vehicle_id', $driverVehicle->vehicle_id)
            ->orderBy('id', 'desc')
            ->get();

        $apiKey = env('GOOGLE_MAP_KEY');
        $filteredOrders = collect(); // store only nearby orders

        foreach ($orders as $order) {
            if ($order->pickup_lat && $order->pickup_long) {
                $url = "https://maps.googleapis.com/maps/api/distancematrix/json"
                    . "?origins={$driverLat},{$driverLng}"
                    . "&destinations={$order->pickup_lat},{$order->pickup_long}"
                    . "&mode=driving&key={$apiKey}";

                $response = Http::get($url)->json();

                if ($response['rows'][0]['elements'][0]['status'] === 'OK') {
                    $distanceMeters = $response['rows'][0]['elements'][0]['distance']['value'];
                    $distanceMiles = (float)round($distanceMeters / 1609.34, 2);

                    // ✅ Only include orders within 100 miles
                    if ($distanceMiles <= 20) {
                        // ✅ Calculate driver_amount and admin_amount here
                        if ($vehicleFare) {
                            $commissionPercentage = $vehicleFare->driver_commission; // e.g. 20%
                            $admin_amount = $order->total * ($commissionPercentage / 100);
                            $driver_amount = $order->total - $admin_amount;
                        } else {
                            $driver_amount = $order->total; // fallback
                        }

                        // Add new fields dynamically
                        $order->distance_miles = $distanceMiles;
                        $order->duration_text = $response['rows'][0]['elements'][0]['duration']['text'];
                        $order->driver_amount = round($driver_amount, 2);

                        $filteredOrders->push($order);
                    }
                }
            }
        }

        return $this->successResponse($filteredOrders->values(), 'Orders within 100 miles');
    }



    // ============= driver active order =================
    public function executeDriverActiveOrder($request)
    {
        $driver = getCurrentDriver();

        $order = Order::with('vehicle', 'images','payment','category')
            ->select('orders.*')
            ->selectRaw("(
                3959 * acos(
                    cos(radians(?)) * cos(radians(orders.delivery_lat)) *
                    cos(radians(orders.delivery_long) - radians(?)) +
                    sin(radians(?)) * sin(radians(orders.delivery_lat))
                )
            ) AS distance", [$request->lat, $request->lng, $request->lat])
            ->where('status', 'accepted')
            ->where('driver_id', $driver->id)
            ->get();

        return $this->successResponse($order, 'Driver Current Order.');
    }


    // ============= driver earning history =================
    public function executeDriverEarningHistory()
    {
        $driverId = getCurrentDriver()->id;

        // ✅ Fetch all completed orders with payment relation
        $completedOrders = Order::with('payment')
            ->whereHas('payment')
            ->where('driver_id', $driverId)
            ->where('status', 'completed')
            ->get();

        // ✅ Calculate total earnings from payments
        $totalEarnings = $completedOrders->sum(function ($order) {
            return optional($order->payment)->driver_amount ?? 0;
        });

        // ✅ Filter orders for this week
        $thisWeekOrders = $completedOrders->filter(function ($order) {
            return $order->created_at->between(now()->startOfWeek(), now()->endOfWeek());
        });

        $thisWeekEarnings = $thisWeekOrders->sum(function ($order) {
            return optional($order->payment)->driver_amount ?? 0;
        });

        $thisWeekOrder = $thisWeekOrders->count();

        // ✅ Prepare daily earnings for last 7 days
        $dailyData = [];
        foreach (range(6, 0) as $i) {
            $date = now()->subDays($i)->format('Y-m-d');

            $ordersForDay = $completedOrders->filter(function ($order) use ($date) {
                return $order->created_at->format('Y-m-d') === $date;
            });

            $dailyData[] = [
                'date' => $date,
                'amount' => $ordersForDay->sum(function ($order) {
                    return optional($order->payment)->driver_amount ?? 0;
                }),
            ];
        }

        // ✅ Include driver with payouts and orders
        $driver = Driver::with(['payouts', 'orders.payment'])->find($driverId);

        return $this->successResponse([
            'available_withdrawal' => number_format($totalEarnings, 2),
            'this_week_earning' => number_format($thisWeekEarnings, 2),
            'this_week_order' => $thisWeekOrder,
            'earnings_trend' => $dailyData,
            'transaction_history_orders' => $driver->orders,
            'totalEarnings' => $totalEarnings,
        ], 'Earnings fetched successfully');
    }
}
