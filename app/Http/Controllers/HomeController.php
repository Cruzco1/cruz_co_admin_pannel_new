<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Webhook;
use App\Models\Order;

class HomeController extends Controller
{
    public function dashboard(){
        if (!auth()->check()){
            return redirect('admin/login');
        }elseif ( auth()->user()->type === 'admin'){
            return redirect('admin');
        }
    }

    // ===================== Check Available Balance ======================
    public function checkAvailableBalance(Request $request)
    {
        $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');
        
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? null;
        
        try {
            $event = Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } catch (\Exception $e) {
            Log::error('Webhook error: ' . $e->getMessage());
            return response('Webhook error', 400);
        }
        
        switch ($event->type) {
            
            case 'paymentintent.succeeded':
            // case 'balance.available':
            Log::info('balance.available webhook received');

            $orders = Order::where('status', 'completed')
                ->whereHas('payment', function ($query) {
                    $query->where('driver_payment', 'pending');
                })
                ->with(['payment','driver'])
                ->get();

            foreach ($orders as $order) {
                try {
                    transferToConnectedAccounts($order->id);
                } catch (\Exception $e) {
                    Log::error("Transfer failed for Order #{$order->id}: " . $e->getMessage());
                }
            }

            break;

            default:
                Log::info("Unhandled event type: " . $event->type);
        }
        
        return response('Webhook handled', 200);
    }


}
