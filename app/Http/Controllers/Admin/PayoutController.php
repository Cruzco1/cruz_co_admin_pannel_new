<?php

namespace App\Http\Controllers\Admin;

use Stripe\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\admin\PayoutService;
use Stripe\Stripe;
use Stripe\Invoice;


class PayoutController extends Controller
{
    protected $payoutService;
    protected $stripe;

    public function __construct(PayoutService $payoutService)
    {
        $this->payoutService = $payoutService;
        Stripe::setApiKey(env('STRIPE_SECRET'));
    }


    public function driver_earning()
    {
        // DB::beginTransaction();
        // try {
            $response = $this->payoutService->getDriverEarningsView();
        //     DB::commit();
        // } catch (\Exception $e) {
        //     DB::rollBack();
        //     return back()->with('alert-type', 'error')->with('message', 'Unable to load driver earnings.');
        // }

        return $response;
    }

    public function restaurant_earning()
    {
        DB::beginTransaction();
        try {
            $response = $this->payoutService->getRestaurantEarningsView();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('alert-type', 'error')->with('message', 'Unable to load restaurant earnings.');
        }

        return $response;
    }

    public function store_order_earning_list($restaurant_id)
    {
        DB::beginTransaction();
        try {
            $response = $this->payoutService->getStoreOrders($restaurant_id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('alert-type', 'error')->with('message', 'Unable to load restaurant orders.');
        }

        return $response;
    }

    public function driver_order_earning_list($driver_id)
    {
        DB::beginTransaction();
        try {
            $response = $this->payoutService->getDriverOrders($driver_id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('alert-type', 'error')->with('message', 'Unable to load restaurant orders.');
        }

        return $response;
    }

    public function store_earning_histories_list($restaurant_id)
    {
        DB::beginTransaction();
        try {
            $response = $this->payoutService->getRestaurantEarningHistoriesList($restaurant_id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('alert-type', 'error')->with('message', 'Unable to load restaurant earning histories.');
        }

        return $response;
    }


    public function restaurant_earning_histories()
    {
        DB::beginTransaction();
        try {
            $response = $this->payoutService->getRestaurantEarningHistories();
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to load restaurant earnings.');
        }
    }

    public function driver_earning_histories()
    {
        DB::beginTransaction();
        try {
            $response = $this->payoutService->getDriverEarningHistories();
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to load driver earnings.');
        }
    }

    public function connected_account()
    {
        return view('admin.connected_account.create');
    }

    public function add_connected_account(Request $request)
    {
        
        $request->validate([
            'account_holder_name' => 'required|string',
            'account_number' => 'required|string|min:4|max:17',
            'routing_number' => 'required|string|size:9',
        ]);

        // try {
            $user = Auth::user();

            // Create or retrieve CONNECTED ACCOUNT (not Customer)
            if (!$user->stripe_customer_id) {
               
                $account = Account::create([
                    'type' => 'custom',
                    'country' => 'US',
                    'email' => $user->email, // Required email
                    'business_profile' => [
                        'url' => 'https://yourbusiness.com', // Business website
                        'mcc' => '5734', // Industry code (e.g., 5734 for Computer Software)
                    ],
                    'business_type' => 'individual',
                    'individual' => [
                        'first_name' => $user->first_name,
                        'last_name' => $user->last_name,
                        'phone' => $user->phone, // Required phone
                        'ssn_last_4' => '1234', // Last 4 of SSN
                        'email' => $user->email, // Individual email
                        'address' => [
                            'line1' => $request->address_line1,
                            'city' => $request->city,
                            'state' => $request->state,
                            'postal_code' => $request->zip,
                            'country' => 'US',
                        ],
                        'dob' => [
                            'day' => $request->dob_day,
                            'month' => $request->dob_month,
                            'year' => $request->dob_year,
                        ],
                    ],
                    'tos_acceptance' => [
                        'date' => time(),
                        'ip' => $request->ip(),
                    ],
                    'capabilities' => [
                        'card_payments' => ['requested' => true],
                        'transfers' => ['requested' => true],
                    ],
                ]);
                
                // In test mode only!
                 \Stripe\Account::update(
                    $account->id,
                    [
                        'individual' => [
                            'ssn_last_4' => '0000', // Test SSN
                            // 'verification' => [
                            //     'document' => [
                            //         'verified' => true // Auto-verify in test mode
                            //     ]
                            // ]
                        ]
                    ]
                );
                $user->stripe_customer_id = $account->id;
                $user->save();

                $externalAccount = Account::createExternalAccount(
                $user->stripe_customer_id,  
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
            
            }



            return redirect()->route('admin.connected_account')
                ->with('success', 'Bank account added successfully!');
                
        // } catch (\Exception $e) {
        //     return redirect()->back()
        //         ->with('error', $e->getMessage())
        //         ->withInput();
        // }   
    }

    public function invoice($id)
    {
        $id= 'in_1RndORRpOGjd1ikzbAzphIf7';
        // Set your Stripe secret key
        Stripe::setApiKey(env('STRIPE_SECRET'));

        // Retrieve the invoice
        $invoice = Invoice::retrieve($id);

        // Finalize the invoice only if it's in draft status
        if ($invoice->status === 'draft') {
            $invoice = $invoice->finalizeInvoice();
        }

        // Get the hosted invoice URL
        $invoiceUrl = $invoice->hosted_invoice_url;

        // Redirect to hosted invoice
        return redirect($invoiceUrl);
    }
}
