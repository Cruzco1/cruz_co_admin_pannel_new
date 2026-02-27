<?php

namespace App\Http\Controllers\api\Driver;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Driver\AddConnectedAccountRequest;
use App\Models\UserBankAccount;
use App\Services\Api\Driver\AccountService;

class AccountController extends Controller
{
    protected $accountService;

    public function __construct(AccountService $accountService)
    {
        $this->accountService = $accountService;
    }

        // ============= account api =================
    public function addAccount(AddConnectedAccountRequest $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->accountService->executeAddConnectedAccountBank($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

        // ============= account list api =================
    public function accountList()
    {

        DB::beginTransaction();
        try {
            $response = $this->accountService->executeAddConnectedAccount();
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }

    }

        // ============= make default api =================
    public function makeDefault($id)
    {
        $bankAccounts = UserBankAccount::where('id', $id)
        ->first();
        if($bankAccounts)
        {
            UserBankAccount::where('user_id', $bankAccounts->user_id)
            ->update(['default' => 0]);

            $bankAccounts->update([
                'default' => 1
            ]);

            return $this->successResponse($bankAccounts, 'Driver account updated.');

        }
    }

        // ============= delete bank api =================
    public function deleteBank($id)
    {
        $bankAccounts = UserBankAccount::where('id', $id)
        ->first();
        if($bankAccounts)
        {
            $bankAccounts->delete();

            return $this->successResponse($bankAccounts, 'Driver account deleted updated.');

        }
    }

        // ============= withdraw amount api =================
    public function withDrawAvailableBalance(Request $request)
    {
        $request->validate([
            'amount'=>'required'
        ]);

        DB::beginTransaction();
        try {
            $response = $this->accountService->executeWithDrawAvailableBalance($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

        // ============= check available balance api =================
    public function availableBalance()
    {
        DB::beginTransaction();
        try {
            $response = $this->accountService->executeAvailableBalance();
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function stripeConnectedAccount()
    {
        DB::beginTransaction();
        try {
            $response = $this->accountService->executesStripeConnectedAccount();
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

      // ============= check onboarding api =================
    public function onboardingComplete()
    {
        DB::beginTransaction();
        try {
            $response = $this->accountService->executeOnboardingComplete();
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
        // ============= delete account api =================
    public function deleteAccount()
    {
        DB::beginTransaction();
        try {
            $response = $this->accountService->executeDeleteStripeAccount();
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
}
