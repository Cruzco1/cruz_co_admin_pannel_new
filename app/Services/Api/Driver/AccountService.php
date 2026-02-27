<?php

namespace App\Services\Api\Driver;
use Log;
use Carbon\Carbon;
use Stripe\Stripe;
use Stripe\Account;
use App\Models\User;
use App\Models\Payment;
use App\Models\RestaurantPayment;
use App\Models\Order;
use App\Models\DriverPayment;
use Stripe\BalanceTransaction;
use App\Models\UserBankAccount;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Stripe\AccountLink;

class AccountService extends Controller {

    protected $stripe;

    public function __construct()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }
    
    public function executeAddConnectedAccountBank($request)
    {

        // Add bank account to CONNECTED ACCOUNT
        $accountId = auth()->user()->stripe_account_id;
        
        $updatedAccount = Account::update($accountId, [
            'individual' => [
                'ssn_last_4' => $request->ssn
            ],
        ]);

        // Add bank account to CONNECTED ACCOUNT
        $externalAccount = Account::createExternalAccount(
            auth()->user()->stripe_account_id,  
            [
                'external_account' => [
                    'object' => 'bank_account',
                    'country' => 'US',
                    'currency' => 'usd',
                    'account_holder_name' => $request->account_holder_name,
                    'account_holder_type' => 'individual',
                    'account_number' => $request->account_number,
                    'routing_number' => $request->routing_number,
                ],
            ]
        );

            // Store locally
        $alreadyExists = DB::table('user_bank_accounts')
            ->where('user_id', auth()->user()->id)
            ->exists();

        DB::table('user_bank_accounts')->insert([
            'user_id' => auth()->user()->id,
            'bank_id_in_stripe' => $externalAccount->id,
            'last4' => $externalAccount->last4,
            'bank_name' => $externalAccount->bank_name,
            'status' => $externalAccount->status,
            'default' => $alreadyExists ? 0 : 1,
        ]);


        return $this->successResponse(null, 'Driver account added successfully.');
    }

    public function executeAddConnectedAccount()
    {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        $bankAccounts = DB::table('user_bank_accounts')
            ->where('user_id', auth()->id())
            ->get();

        $user = User::with('driver.driverAddress')->find(auth()->id());

        if (!$user->stripe_account_id) {
            list($year, $month, $day) = explode('-', $user->date_of_birth);

            $parts = explode(", ", $user->driver->driverAddress->address);
            $line1 = $parts[0];

            $account = \Stripe\Account::create([
                'type' => 'custom',
                'country' => 'US',
                'email' => $user->email,

                'capabilities' => [
                    'card_payments' => ['requested' => true],
                    'transfers' => ['requested' => true],
                ],

                'business_type' => 'individual',

                'individual' => [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'dob' => [
                        'day' => (int) $day,
                        'month' => (int) $month,
                        'year' => (int) $year,
                    ],
                    'address' => [
                        'line1' => $line1,
                        'city' => $user->driver->city,
                        'state' => $user->driver->state,
                        'postal_code' => $user->driver->postal_code,
                        'country' => 'US',
                    ],
                ],

                'business_profile' => [
                    'product_description' => 'Delivery driver for mobile food app',
                    'mcc' => '4121', // MCC for taxi/limo (adjust as needed)
                ],

                'tos_acceptance' => [
                    'date' => time(),
                    'ip' => getIp(), // Or use: request()->ip()
                ],
            ]);

            $user->stripe_account_id = $account->id;
            $user->save();
        }

        return $this->successResponse($bankAccounts, 'Driver account list.');
    }

    public function executeWithDrawAvailableBalance($request)
    {
        $stripeAccountId = auth()->user()->stripe_account_id;
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));

        // Retrieve Stripe balance for connected account
        $balance = $stripe->balance->retrieve([], [
            'stripe_account' => $stripeAccountId
        ]);

        // Convert available and pending balances from cents to USD
        $availableAmount = (!empty($balance->available) && isset($balance->available[0]['amount']))
            ? $balance->available[0]['amount'] / 100
            : 0;

        $pendingAmount = (!empty($balance->pending) && isset($balance->pending[0]['amount']))
            ? $balance->pending[0]['amount'] / 100
            : 0;
        $availableDays = null;

        // If there’s a pending balance, find out when it becomes available
        if ($pendingAmount > 0) {
            $transactions = $stripe->balanceTransactions->all([
                'limit' => 1,
            ], [
                'stripe_account' => $stripeAccountId
            ]);

            if (!empty($transactions->data)) {
                $tx = $transactions->data[0];
                if (isset($tx->available_on)) {
                    $availableOn = \Carbon\Carbon::createFromTimestamp($tx->available_on);
                    $today = \Carbon\Carbon::now();
                    $availableDays = $today->diffInDays($availableOn, false);
                }
            }
        }

        // If requested amount is greater than available
        if ($request->amount > $availableAmount) {
            $msg = "You currently have only $" . number_format($availableAmount, 2) . " available for withdrawal.";
            if( $pendingAmount > 0 )
            {
                $msg .= " Your pending balance of $" . number_format($pendingAmount, 2) . " will be available in " . round($availableDays) . " day(s).";
            }

            if ($availableDays !== null && $availableDays >= 0) {
            }

            return $this->forbidden($msg, 400);
        }

        // Create payout
        $payout = $stripe->payouts->create([
            'amount' => $request->amount * 100,
            'currency' => 'usd',
            'method' => 'standard',
        ], [
            'stripe_account' => $stripeAccountId
        ]);

        // Update related orders
        // $ids = explode(',', $request->order_ids);
        // $orders = Order::whereIn('id', $ids)
        //     ->whereHas('payment', function ($query) {
        //         $query->where('driver_payment', 'pending');
        //     })
        //     ->with(['driver', 'payment'])
        //     ->where('status', 'completed')
        //     ->get();

        // $paymentIds = $orders->pluck('payment.id')->filter()->toArray();

        // Payment::whereIn('id', $paymentIds)
        //     ->update([
        //         'driver_payment' => 'paid',
        //         'driver_transaction_id' => $payout->id,
        //     ]);

        // Save payout record
        $payment = new DriverPayment();
        $payment->driver_id = getCurrentDriver(auth()->user()->id)->id;
        $payment->payout_amount = $request->amount;
        $payment->transaction_id = $payout->id;
        $payment->save();

    
        return $this->successResponse(null, 'Withdrawal successful. Your payout is being processed.');

        
    }


    public function executeAvailableBalance()
    {   
        $stripeAccountId = auth()->user()->stripe_account_id;
        if (!$stripeAccountId) {
            return $this->forbidden('Stripe account not connected', 400);
        }

        // Retrieve balance
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
    
        $balance = $stripe->balance->retrieve(null, [
            'stripe_account' => auth()->user()->stripe_account_id
        ]);

        // Get driver earnings
        $driverId = getCurrentDriver()->id;
        $transfers = \Stripe\Transfer::all([
            'limit' => 100,
        ]);

        $selected_order_id = [];
        $pendingOrders = collect();
        $availableOrders = collect();

        $pendingTotal = 0;
        $availableTotal = 0;
        foreach ($transfers->autoPagingIterator() as $transfer) {
            // Match only transfers sent to this restaurant
            if ($transfer->destination !== $stripeAccountId) {
                continue;
            }

            $transaction = \Stripe\BalanceTransaction::retrieve($transfer->balance_transaction);
            
            $orderId = $transfer->metadata->order_id ?? null;
            
            // Load order from DB using metadata
            
            $order = Order::whereHas('payment', function ($query) {
                    $query->where('driver_payment', 'pending');
                })
                ->where('status', 'completed')
                ->where('id', $orderId)
                ->where('driver_id', $driverId)
                ->first();

            if (!$order) continue;

            $orderInfo = [
                'order_id' => $order->id,
                'amount' => abs($transaction->amount / 100),
                'available_on' => date('Y-m-d', $transaction->available_on),
                'created' => date('Y-m-d', $transaction->created),
                
            ];


            $selected_order_id[] = $order->id;

            // ✅ Categorize as pending / available
            if ($transaction->available_on > time()) {
                $pendingOrders[] = $orderInfo;
                $pendingTotal += abs($transaction->amount / 100);
            } else {
                $availableOrders[] = $orderInfo;
                $availableTotal += abs($transaction->amount / 100);
            }
            
        }

        // Get completed orders for total earnings
        $completedOrders = Order::whereHas('payment', function($query) {
                $query->where('driver_payment', 'paid');
            })
            ->where('driver_id', $driverId)
            ->where('status', 'completed')
            ->with('payment') // eager load payments
            ->get();

        $totalEarnings = $completedOrders->sum(function ($order) {
            return optional($order->payment)->restaurant_amount ?? 0;
        });
        $data =[
            'available_orders' => $availableOrders,
            'availableTotal'=>$availableTotal,
            'pendingTotal'=> $pendingTotal,
        ];

        return $this->successResponse($data, 'Available balance details retrieved successfully');
    }

    public function executesStripeConnectedAccount()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $user = User::with('driver.driverAddress')->find(auth()->id());

        if (!$user->stripe_account_id) 
        {
            // 1️⃣ Create Express Account
            $account = Account::create([
                'type' => 'express',
                'country' => 'US', // Test mode supports US well
                'email' => $user->email,
                'capabilities' => [
                    'card_payments' => ['requested' => true],
                    'transfers' => ['requested' => true],
                ],
            ]);

            // 2️⃣ Save account ID to your DB
            $user->stripe_account_id = $account->id;
            $user->save();
        }

        // 3️⃣ Create Account Onboarding Link
        $accountLink = AccountLink::create([
            'account' => $user->stripe_account_id, // ✅ Correct field
            'refresh_url' => 'https://cruzcoservices.com/',
            'return_url' => 'https://cruzcoservices.com/',
            'type' => 'account_onboarding',
        ]);

        // 4️⃣ Return onboarding URL
        return $this->successResponse($accountLink->url, 'Stripe onboarding link created successfully.');
    }

    public function executeOnboardingComplete()
    {
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        $user = auth()->user();

        if (!$user->stripe_account_id) {
            return response()->json([
                'status' => false,
                'message' => 'Stripe account not found for this user.',
            ], 404);
        }

        try {
            // Retrieve all external (bank) accounts for the connected account
            $bankAccounts = \Stripe\Account::allExternalAccounts(
                $user->stripe_account_id,
                ['object' => 'bank_account']
            );

            // Filter only required fields
            $filtered = collect($bankAccounts->data)->map(function ($bank) {
                return [
                    'bank_name' => $bank->bank_name ?? null,
                    'country' => $bank->country ?? null,
                    'currency' => $bank->currency ?? null,
                    'last4' => $bank->last4 ?? null,
                    'routing_number' => $bank->routing_number ?? null,
                    'status' => $bank->status ?? null,
                ];
            });

            return response()->json([
                'status' => true,
                'bank_accounts' => $filtered,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function executeDeleteStripeAccount()
    {
        $user = auth()->user();
        $user->stripe_account_id = null;
        $user->save();

        return $this->successResponse(null, 'delete successfully.');
    }
    

}