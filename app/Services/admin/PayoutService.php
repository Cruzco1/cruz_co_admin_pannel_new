<?php

namespace App\Services\admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use App\Models\Restaurant;

class PayoutService extends Controller
{
    /**
     * Create a new class instance.
     */

    public function getDriverEarningsView()
    {
        $drivers = Driver::whereHas('orders', function ($query) {
            $query->where('status', 'completed')
            ->whereHas('payment', function ($query) {
                $query->where('driver_payment', 'pending');
            });
        })
            ->withCount([
                'orders' => function ($query) {
                    $query->where('status', 'completed')
                    ->whereHas('payment', function ($query) {
                        $query->where('driver_payment', 'pending');
                    });
                }
            ])
            ->with([
                'orders' => function ($query) {
                    $query->where('status', 'completed')
                    ->whereHas('payment', function ($query) {
                        $query->where('driver_payment', 'pending');
                    });
                },
                'orders.payment'
            ])
            ->get();


        $drivers->each(function ($driver) {
            $driver->driver_earning = $driver->orders->sum(function ($order) {
                return optional($order->payment)->driver_payment == 'pending'
                    ? optional($order->payment)->driver_amount
                    : 200;
            });
        });

        return view('admin.earnings.driver_earning', compact('drivers'));
    }


    public function getRestaurantEarningsView()
    {
        $restaurants = Restaurant::whereHas('orders', function ($query) {
            $query->where('status', 'pending')
            ->whereHas('payment', function ($query) {
                $query->where('restaurant_payment', 'pending');
            });
        })
            ->withCount([
                'orders' => function ($query) {
                    $query->where('status', 'pending')
                    ->whereHas('payment', function ($query) {
                        $query->where('restaurant_payment', 'pending');
                    });
                }
            ])
            ->with([
                'orders' => function ($query) {
                    $query->where('status', 'pending')
                    ->whereHas('payment', function ($query) {
                        $query->where('restaurant_payment', 'pending');
                    });
                },
                'orders.payment'
            ])
            ->get();

        $restaurants->each(function ($restaurant) {
            $restaurant->total_earnings = $restaurant->orders->sum(function ($order) {
                return optional($order->payment)->restaurant_payment == 'pending'
                    ? optional($order->payment)->restaurant_amount
                    : 200;
            });
        });

        return view('admin.earnings.restaurant_earning', compact('restaurants'));
    }



    public function getStoreOrders($restaurant_id)
    {
        
        $orders = Order::with('payment')->where('restaurant_id', $restaurant_id)
               ->where('status', 'pending')
               ->get();


        return view('admin.earnings.show-rest-order', compact('orders'));
    }

    public function getDriverOrders($driver_id)
    {
        $orders = Order::whereHas('user') // check order has a user
            ->whereHas('driver')     // check order has a driver whose user exists
            ->with(['user', 'driver']) // eager load both relationships
            ->where('driver_id', $driver_id)
            // ->where('status', 'delivered')
            ->get();

        return view('admin.earnings.show-driver-order', compact('orders'));
    }



    public function getRestaurantEarningHistories()
    {
        $restaurants = Restaurant::whereHas('orders', function ($query) {
            $query->where('status', 'completed');
        })
            ->withCount([
                'orders' => function ($query) {
                    $query->where('status', 'completed');
                }
            ])
            ->with([
                'orders' => function ($query) {
                    $query->where('status', 'completed')->with([
                        'payment' => function ($query) {
                            $query->where('restaurant_payment', 'paid');
                        }
                    ]);
                }
            ])
            ->get();

        $restaurants->each(function ($restaurant) {
            $restaurant->total_earnings = $restaurant->orders->sum(function ($order) {
                return optional($order->payment)->total ?? 0;
            });
        });

        return view('admin.earning_histories.restaurant_earning_history', compact('restaurants'));
    }


    public function getDriverEarningHistories()
    {
        $drivers = Driver::whereHas('orders', function ($query) {
            $query->where('status', 'delivered');
            // ->whereHas('payment', function ($query) {
            //     $query->where('driver_payment', 'paid');
            // });
        })
            ->withCount([
                'orders' => function ($query) {
                    $query->where('status', 'delivered');
                    // ->whereHas('payment', function ($query) {
                    //     $query->where('driver_payment', 'paid');
                    // });
                }
            ])
            ->with([
                'orders' => function ($query) {
                    $query->where('status', 'delivered');
                    // ->whereHas('payment', function ($query) {
                    //     $query->where('driver_payment', 'paid');
                    // });
                },
                'orders.payment'
            ])
            ->get();

        $drivers->each(function ($driver) {
            $driver->driver_earning = $driver->orders->sum(function ($order) {
                return optional($order->payment)->driver_payment === 'paid'
                    ? (optional($order->payment)->total ?? 0)
                    : 0;
            });

            $driver->total_orders = $driver->orders->count();
        });



        return view('admin.earning_histories.driver_earning', compact('drivers'));
    }

    public function getRestaurantEarningHistoriesList($restaurant_id)
    {
        $orders = Order::with('payment')->where('restaurant_id', $restaurant_id)
            ->where('status', 'completed')
            ->get();

        return view('admin.earnings.show-rest-order', compact('orders'));
    }
}
