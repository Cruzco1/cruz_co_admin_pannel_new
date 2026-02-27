<?php

namespace App\Services\Api;
use App\Models\User;
use App\Mail\SendOtp;
use App\Models\Driver;
use App\Mail\UserSendOtp;
use App\Mail\ForgotPasswordMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthService extends Controller {

     // =============== SignUp Api : ==================
    public function executeSignUp($request){

        $user_exist = User::where('email', $request->email)->where('type','user')->first();
        if($user_exist)
        {
            return $this->forbidden('Email already registered.');
        }
        
        $user  = new User();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name; 
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->device_token = $request->device_token;
        $user->stripe_customer_id = $request->stripe_customer_id;
        $user->type = $request->type;
        $user->phone = $request->phone;
        $user->is_verified = 1;

        if ($request->hasFile('image')) {
            $imagePath = uploadFile($request->file('image'), 'user');
            $user->image = $imagePath;
        }

        $user->save();
        $user = User::find($user->id);
        $user->token = $user->createToken('auth_token')->plainTextToken;
        // Otp Email Send 
        Mail::to($request->email)->send(new SendOtp($user));
        
        // notification 

        return $this->successResponse($user, 'User registered successfully');
    }


        // ===============Driver  SignUp Api : ==================
    public function executeDriverSignUp($request)
    {
        $otp = rand(444444, 555555);

        // Check if user already exists
        $user = User::where('email', $request->email)->where('type','driver')->first();

        if ($user && $user->is_verified == 1) {
            // Already registered and verified
            return $this->forbidden('Email already registered.');
        }

        if ($user && $user->is_verified == 0) {
            // User exists but not verified, update OTP
            $user->otp_code = $otp;
            $user->password = Hash::make($request->password);
            $user->device_token = $request->device_token;
            $user->save();
        } else {
            // Create a new user
            
            $user = new User();
            $user->otp_code = $otp;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->type = 'driver';
            $user->device_token = $request->device_token;
            $user->stripe_customer_id = $request->stripe_customer_id;
            $user->is_verified = 0;
            $user->save();

            // Create driver record only if user is new
            $driver = new Driver();
            $driver->user_id = $user->id;
            $driver->save();
        }

        // Refresh user with relationship
        $user = User::with('driver')->find($user->id);
        $user->token = $user->createToken('auth_token')->plainTextToken;

        // Send OTP email
        Mail::to($request->email)->send(new SendOtp($user));

        return $this->successResponse($user, 'OTP sent successfully.');
    }



    // =============== Login Api : ==========================
    public function executeLogin($request){

        $type =  isset($request->type) ? $request->type : 'user';  
        $user = User::where('type',$type)->where('email', $request->email)->latest()->first();
        if (!$user){
            return $this->forbidden('No account found with this email.');
        }
        
        if (!password_verify($request->password, $user->password)) {
            return $this->forbidden('Incorrect password');
        }
        // Log the user in
        auth()->login($user);
        if ($request->filled('device_token')) {
            $user->update(['device_token' => $request->device_token]);
        }
        $user->token = $user->createToken('auth_token')->plainTextToken;
        return $this->successResponse($user, 'Logged In Successfully');
    }

    // =============== User Logout Api : ==========================
    public function executeLogout() {
       
        $user = Auth::user();
        if (!$user) {
            $this->unAuthorized('unAuthorized');
        }
        // Get the current access token
        $currentToken = $user->currentAccessToken();
        
        // Revoke the current access token
        if ($currentToken) {
            $currentToken->delete();
        }
        
        return $this->successResponse(null, 'Logout Successfully');
    }

    // =============== Confirm Code Api : ==========================
    public function executeConfirmCode($request){
            
        $user = User::where('email', $request->email)->latest()->first();
        if (!$user){
            return $this->notFound('No account found with this email.');
        }

        if(!is_null($user->otp_code)){
            if ($user->otp_code == $request->otp_code) {
                // OTP verified, set to null
                $user->otp_code = null;
                $user->save();
                return $this->successResponse($user, 'OTP verified successfully.');
            } else {
                return $this->failedValidationError('Invalid code. Please try again.');
            }
        }else{
            return $this->failedValidationError('Request for resend otp code.');
        }
    }

    // =============== Forgot Password Api : ==========================
    public function executeForgotPassword($request){
        
        $user = User::where('email', $request->email)->where('type', $request->type)->first();
        if (!$user){
            return $this->notFound('No account found with this phone.');
        }

        $user->password = Hash::make($request->password);
        $user->save();
            
        // Mail::to($user->email)->send(new ForgotPasswordMail($user));
       
        return $this->successResponse(null, 'Your Password is updated successfully.');
    }


    // =============== Update Password Api : ==========================
    public function executeUpdatePassword($request)
    {
        $user = User::where('email', $request->email)->where('type' , $request->type)->first();
    
        // Check if the user exists
        if (!$user) {
            return $this->notFound('No account found with this email.');
        }
    
        // Check if OTP is not null
        if (!is_null($user->otp_code)) {
            if ($user->otp_code == $request->otp_code) {
                if(!isset($request->password) || empty($request->password)){
                    return $this->failedValidationError('Please enter the password.');
                }
                // OTP is correct, reset OTP and update password
                $user->otp_code = null;
                $user->password = Hash::make($request->password);
                $user->save();
                
                return $this->successResponse(null, 'Your password has been updated successfully.');
            }
    
            // OTP is incorrect
            return $this->failedValidationError('The OTP you entered is incorrect. Please try again.');
        }
    
        // If OTP is already null, resend a new OTP
        $newOtp = rand(100000, 999999);
        $user->otp_code = $newOtp;
        $user->save();
    
        // Resend OTP Email
        Mail::to($user->email)->send(new ForgotPasswordMail($user));
        
        return $this->successResponse(null, 'Your OTP has expired. A new code has been sent to your email.');
    }
    
    // =============== Resend Otp Code Api: ==========================
    public function executeResendOtpCode($request)
    {
        if (!$request->email){
            return $this->failedValidationError('Email is required.');
        }
        $user = User::where('email', $request->email)->where('type', $request->type)->first();
        if (!$user){
            return $this->notFound('No account found with this email.');
        }
        $newOtp = rand(100000, 999999);
        $user->otp_code = $newOtp;
        $user->save();
        Mail::to($user->email)->send(new SendOtp($user));
        return $this->successResponse(null, 'A new verification code has been sent to your email. Please check your inbox');
    }

    public function softDelete()
    {
        $user =  User::find(auth()->user()->id)->delete();
        if($user){
            return $this->successResponse(null, 'User deleted successfully.');
        }
    }

    public function executeSocialLogin($request)
    {     
        $user = User::where(function ($query) use ($request) {
            if ($request->filled('social_id')) {
                $query->where('social_id', $request->social_id);
            }

            if ($request->filled('apple_id')) {
                $query->orWhere('apple_id', $request->apple_id);
            }
        })
        ->orWhere('email', $request->email)
        ->first();
        if (!$user){
            // Register the user
            $user  = new User();
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->social_id = $request->social_id;
            $user->apple_id = $request->apple_id;
            $user->type = 'user';
            $user->phone = $request->phone;
            $user->device_token = $request->device_token;
            if ($request->hasFile('image')) {
                $imagePath = uploadFile($request->file('image'), 'user');
                $user->image = $imagePath;
            }
            $user->save();
        } else {
            // Update device token if provided
            if ($request->filled('device_token')) {
                $user->update(['device_token' => $request->device_token]);
            }
        }

        // Log the user in
        auth()->login($user);
        $user->token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse($user, 'Logged In Successfully');
    }

     public function executesCheckUserExist($request)
    {
        $user = User::Where('phone', $request->phone)->first();
        if ($user) {
            return $this->successResponse(true, 'User exist.');
        } else {
            return $this->successResponse(false, 'User not exist.');
        }
    }

        // =============== send Otp Code Api: ==========================
    public function executeSendOtp($request)
    {
        if($request->is_forget){
            $user = User::where('email', $request->email)->where('type','user')->first();
            if (!$user){
                return $this->notFound('No account found with this email.');
            }
        }
        $otp = rand(100000, 999999);
        $email = $request->email;
        Mail::to($request->email)->send(new UserSendOtp($otp ,$email));

        return $this->successResponse($otp, 'OTP sent successfully.');
    }
   
}
