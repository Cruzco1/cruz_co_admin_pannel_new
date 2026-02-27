<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\api\SettingController;
use Illuminate\Support\Facades\Route;



Route::controller(AuthController::class)->group(function () {
    Route::post('sign-up', 'signUp');
    Route::post('driver-sign-up', 'driverSignUp');
    Route::post('login', 'login');
    Route::post('forgot-password', 'forgotPassword');
    Route::post('verify-otp-code', 'verifyOtpCode');
    Route::post('update-password', 'updatePassword');
    Route::post('resend-otp-code', 'resendOtpCode');
    Route::post('social-login', 'socialLogin');
    Route::post('check_user_exist', 'checkUserExist');
    Route::post('send-otp', 'sendOtp');
    
});


Route::controller(SettingController::class)->group(function () {
    Route::get('policies', 'Policies');
    
});

Route::middleware('auth:sanctum')->group(function () {

    Route::controller(AuthController::class)->group(function () {
        Route::post('logout', 'logout');
    });

});


