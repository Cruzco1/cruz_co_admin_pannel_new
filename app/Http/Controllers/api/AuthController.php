<?php

namespace App\Http\Controllers\api;

use Illuminate\Http\Request;
use App\Services\Api\AuthService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\SocialLoginRequest;
use App\Http\Requests\Api\Auth\DriverSingupRequest;
use App\Http\Requests\Api\Auth\SignUpRequest;
use App\Http\Requests\Api\Auth\VerifyOtpCodeRequest;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService){}

    // ============= User Register =================
    public function signUp(SignUpRequest $request)
    {
        // Request will be validate in Requests/RegisterRequest :
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeSignUp($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollback();
            return $this->serverError($e->getMessage());
        }
    }

    // ============= Driver Register =================
    public function driverSignUp(DriverSingupRequest $request)
    {
        // Request will be validate in Requests/RegisterRequest :
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeDriverSignUp($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollback();
            return $this->serverError($e->getMessage());
        }
    }

    // ============= User login =================
    public function login(Request $request){
        // Request will be validate in Requests/LoginRequest :
        $request->validate([
            'device_token' => 'required',
            'email' => 'required',
            'password' => 'required',
            'type'=> 'required',
        ]);
        
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeLogin($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollback();
            return $this->serverError($e->getMessage());
        }
    }

    // ============= User Logout =================
    public function logout()
    {
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeLogout();
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollback();
            return $this->serverError($e->getMessage());
        }
        
    }

    // ============= User Forgot Password =================
    public function forgotPassword(Request $request)
    {
        // Request will be validate in Requests/ForgotPasswordRequest :
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeForgotPassword($request);
            DB::commit();
            return $response;
        } catch (\Exception $ex) {
            DB::rollback();
            return $this->serverError($ex->getMessage());
        }
    }
 
    // ============= User Confirm Code =================
    public function verifyOtpCode(VerifyOtpCodeRequest $request)
    {
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeConfirmCode($request);
            DB::commit();
            return $response;
        } catch (\Exception $ex) {
            DB::rollback();
            return $this->serverError($ex->getMessage());
        }
    }
 
    // ============= User Update Password =================
    public function updatePassword(Request $request)
    {
        // Request will be validate in Requests/UpdatePasswordRequest :
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeUpdatePassword($request);
            DB::commit();
            return $response;
        } catch (\Exception $ex) {
            DB::rollback();
            return $this->serverError($ex->getMessage());
        }
    }

    
     // ============= Resend Otp Code =================
    public function resendOtpCode(Request $request)
    {
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeResendOtpCode($request);
            DB::commit();
            return $response;
        } catch (\Exception $ex) {
            DB::rollback();
            return $this->serverError($ex->getMessage());
        }
    }

    public function softDelete()
    {
        try {
            DB::beginTransaction();
            $response =  $this->authService->softDelete();
            DB::commit();
            return $response;
        } catch (\Exception $ex) {
            DB::rollback();
            return $this->serverError($ex->getMessage());
        }
    }
    
    public function socialLogin(SocialLoginRequest $request)
    {
        try {
            DB::beginTransaction();
            $response =  $this->authService->executeSocialLogin($request);
            DB::commit();
            return $response;
        } catch (\Exception $ex) {
            DB::rollback();
            return $this->serverError($ex->getMessage());
        }
    }

    public function checkUserExist(Request $request)
    {
        $request->validate([
            'phone' => 'required',
        ]);

        DB::beginTransaction();
        try {
            DB::commit();
            return $this->authService->executesCheckUserExist($request);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required',
        ]);

        DB::beginTransaction();
        try {
            DB::commit();
            return $this->authService->executeSendOtp($request);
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
