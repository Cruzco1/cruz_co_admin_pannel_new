<?php

namespace App\Services\admin;

use Exception;
use Stripe\Stripe;
use App\Models\Addon;
use App\Models\Order;
use App\Models\Charge;
use App\Models\Driver;
use App\Models\Product;
use App\Models\OrderAddon;
use App\Models\Restaurant;
use App\Models\Notification;
use App\Models\OrderHistory;
use Illuminate\Support\Carbon;
use App\Http\Controllers\Controller;
use App\Helper\FirebaseNotificationHelper;

class OrderService extends Controller
{

    protected $stripe;

    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }


    /**
     * Create a new class instance.
     */

    public function getOngoingOrders()
    {
        $orders = Order::where('status', 'on_the_way')
            ->orderBy('id', 'desc')
            ->latest()
            ->get();

        return $orders;
    }

    public function getOrderDetail($id)
    {
        $order = Order::with(['images','driver',])->findOrFail($id);
        return compact('order');
    }

    public function getOrderDriverDetail($id)
    {
        $order = Order::with([
            'order_details.product',
            'user',
            'payment',
            'order_details.order_add_ons.addon.add_on_title',
            'driver',
        ])->findOrFail($id);

        $deliveryCharges = $order->delivery_charges;
        $driverTip = $order->driver_tip;
        $driver = Driver::find($order->driver_id);

        $driverAmount = $deliveryCharges + $driverTip;

        // Stripe Fee (real): 2.9% + 0.30
        $stripeFeeDriver = (2.9 / 100 * $driverAmount) + 0.30;

        // Driver earning: delivery + tip - stripe fee
        $driverEarning = $driverAmount - $stripeFeeDriver;

        $totalPrice = $order->order_details->sum('price');
        $drivers = Driver::where('status', 'online')->get();

        return compact(
            'order',
            'totalPrice',
            'drivers',
            'driver',
            'driverAmount',
            'stripeFeeDriver',
            'driverEarning'
        );
    }






    public function getAllOrders()
    {
        date_default_timezone_set("America/New_York");
        return [
            'orders' => Order::get(),
        ];
    }

    public function getCompleteOrders()
    {
        $orders = Order::where('status', 'completed')
            ->orderBy('id', 'desc')
            ->latest()
            ->get();

        return $orders;
    }


    public function addProduct(array $data): array
    {
        $charge = Charge::first();
        $order = Order::findOrFail($data['order_id']);
        $order_no = $order->order_no;

        $new_order = $order->replicate();
        $new_order->product_id = $data['prod_id'];
        $new_order->qty = $data['prod_qty'];
        $new_order->save();

        $product = $new_order->product;
        $price = $product->price * $data['prod_qty'];
        $addonPrice = 0;

        if (!empty($data['addon_id'])) {
            foreach ($data['addon_id'] as $addon_id) {
                OrderAddon::create([
                    'order_id' => $new_order->id,
                    'addon_id' => $addon_id,
                ]);
                $addonPrice += Addon::find($addon_id)->price * $data['prod_qty'];
            }
        }

        $subtotal = $new_order->sub_total + $price + $addonPrice;
        $tax = ($price + $addonPrice) * ($charge->tax / 100);
        $total = $new_order->total + $price + $addonPrice + $tax;

        Order::where('order_no', $order_no)->update([
            'sub_total' => $subtotal,
            'total' => $total,
            'tax' => $new_order->tax + $tax,
        ]);

        // Remove original product from order
        $addonPrice = $order->order_addon->sum(fn($addon) => Addon::find($addon->addon_id)->price);
        $originalPrice = ($order->product->price + $addonPrice) * $order->qty;
        $originalTax = $originalPrice * ($charge->tax / 100);

        Order::where('order_no', $order_no)->update([
            'sub_total' => $subtotal - $originalPrice,
            'total' => $total - $originalPrice - $originalTax,
            'tax' => $new_order->tax + $tax - $originalTax,
        ]);

        $order->delete();

        return ['type' => 'success', 'message' => 'Product Replaced successfully'];
    }

    public function deleteItem($id): array
    {
        $order = Order::findOrFail($id);
        $charge = Charge::first();

        if (Order::where('order_no', $order->order_no)->count() == 1) {
            $order->update(['status' => 'cancelled']);
            return ['type' => 'success', 'message' => 'Order Cancelled successfully'];
        }

        $addonPrice = $order->order_addon->sum(fn($addon) => Addon::find($addon->addon_id)->price);
        $productTotal = ($order->product->price + $addonPrice) * $order->qty;
        $tax = $productTotal * ($charge->tax / 100);

        Order::where('order_no', $order->order_no)->update([
            'sub_total' => $order->sub_total - $productTotal,
            'total' => $order->total - $productTotal - $tax,
            'tax' => $order->tax - $tax,
        ]);

        $order->delete();

        return ['type' => 'success', 'message' => 'Item Deleted successfully'];
    }

    public function cancelOrder($orderNo): array
    {
        Order::where('order_no', $orderNo)->update(['status' => 'cancelled']);
        return ['type' => 'success', 'message' => 'Order Cancelled successfully'];
    }

    public function getOrderHistory(?string $from = null, ?string $till = null): array
    {
        $orders = Order::whereNotIn('status', ['completed', 'cancelled']);
        $completed = Order::where('status', 'completed');
        $cancelled = Order::where('status', 'cancelled');

        if ($from) {
            $orders->whereDate('updated_at', '>=', $from);
            $completed->whereDate('updated_at', '>=', $from);
            $cancelled->whereDate('updated_at', '>=', $from);
        }

        if ($till) {
            $orders->whereDate('updated_at', '<=', $till);
            $completed->whereDate('updated_at', '<=', $till);
            $cancelled->whereDate('updated_at', '<=', $till);
        }

        return [
            'orders' => $orders->latest()->paginate(10),
            'completedOrders' => $completed->latest()->paginate(10),
            'cancelledOrders' => $cancelled->latest()->paginate(10),
        ];
    }

    public function completeOrder(string $orderNo): void
    {
        Order::where('order_no', $orderNo)->update(['status' => 'completed']);
    }

    public function getOrdersByStatus(string $status)
    {
        return Order::where('status', $status)->get();
    }

    public function getScheduledOrders()
    {
        $now = Carbon::now();
        return Order::where('scheduled_date', '!=', $now)
            ->orWhere('status', 'scheduled')
            ->get();
    }

    public function getOrderDetails(string $orderNo): array
    {
        $orders = Order::where('order_no', $orderNo)->with('order_addon')->get();

        if ($orders->isEmpty()) {
            abort(404);
        }

        $subtotal = 0;
        $order_addon_id = [];

        foreach ($orders as $index => $order) {
            $subtotal += $order->product->price * $order->qty;
            $addonIds = $order->order_addon->pluck('addon_id');
            $order_addon_id[] = $addonIds;
            $subtotal += Addon::whereIn('id', $addonIds)->sum('price');
        }

        return [
            'order' => $orders,
            'subtotal' => $subtotal,
            'order_addon_id' => $order_addon_id,
            'addonTitle' => AddOnTitle::with('addon')->get(),
            'product' => Product::with('addon')->get(),
        ];
    }


    public function showOrder(string $order_no): array
    {
        $order = Order::where('order_no', $order_no)
            ->with('order_addon.addon', 'order_addon.addon.add_on_title', 'product', 'user', 'restaurant', 'driver')
            ->get();

        return [
            'status' => $order->isNotEmpty(),
            'order' => $order,
        ];
    }

    public function toggleProductStatus(int $id): array
    {
        $product = Product::find($id);
        if (!$product) {
            return ['status' => false, 'message' => 'Product not found'];
        }

        $product->status = $product->status == 0 ? 1 : 0;
        $product->save();

        return ['status' => true];
    }

    public function prepareOrder(int $id): array
    {
        $order = Order::find($id);
        if (!$order) {
            return ['status' => false, 'message' => 'Order not found'];
        }

        $order->update(['status' => 'prepairing']);

        // Example notification (uncomment your real notification logic)
        try {
            $body = 'Your Order is Preparing Now!';
            $title = 'Preparing';
            $key = 'newOrder';
            $user_id = $order->user->id;
            $device_token = $order->user->device_token;

            // Notification::notification($body, $title, $device_token, $key, $user_id);

            return ['status' => true, 'message' => 'Order status successfully updated'];
        } catch (Exception $e) {
            return ['status' => false, 'message' => 'Failed to update order status: ' . $e->getMessage()];
        }
    }

    public function deliverOrder(Order $order): array
    {
        $order->status = 'completed';
        $order->save();

        return [
            'status' => true,
            'message' => 'Order delivered successfully',
        ];
    }

    public function assignDriver(int $order_id): array
    {
        $order = Order::find($order_id);
        if (!$order) {
            return ['status' => false, 'message' => 'Order not found'];
        }

        $driver = Driver::where('status', 'online')->first();
        if (!$driver) {
            return ['status' => false, 'message' => 'Driver Not Available'];
        }

        $order->update([
            'driver_id' => $driver->id,
            'status' => 'assign',
            'assigned_at' => now(),
        ]);

        $history = OrderHistory::where('order_id', $order->id)->where('driver_id', $driver->id)->first();
        if (!$history) {
            OrderHistory::create([
                'order_id' => $order->id,
                'driver_id' => $driver->id,
            ]);
        }

        try {
            $body = 'You Have A New Order';
            $title = 'New Order';
            $key = 'newOrder';
            $user_id = $order->user->id;
            $device_token = $order->driver->device_token;

            Notification::notification($body, $title, $device_token, $key, $user_id);

            return ['status' => true, 'message' => 'Order assigned successfully'];
        } catch (Excep $e) {
            return ['status' => false, 'message' => 'Notification failed: ' . $e->getMessage()];
        }
    }


    public function refundOrder($id)
    {
        try {
            $order = Order::with('payment')->findOrFail($id);
    
            $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
            
            // Full refund - no amount specified
            $refund = $stripe->refunds->create([
                'payment_intent' => $order->payment->transaction_id,
                'reason' =>'requested_by_customer',
            ]);

            // Update order and payment
            $order->update(['status' => 'refunded']);
            $order->payment->update([
                'refund_id' => $refund->id,
                'refund_amount' => $order->payment->amount,
                'refund_status' => $refund->status,
            ]);
            
            $body = 'Your order number '.$id.'is refund successfully. it takes 5-10 business days!';
            $title = 'Refund Amount';

            $device_token = $order->user->device_token;
            FirebaseNotificationHelper::sendFcmNotifications($body, $title, $device_token);

            return true;
        } catch (\Exception $e) {
            return $this->serverError('Refund failed: ' . $e->getMessage());
        }
    }
}
