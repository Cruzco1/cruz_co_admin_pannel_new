<?php

use App\Http\Controllers\api\Driver\AccountController;
use App\Http\Controllers\api\Driver\IndexController;
use App\Http\Controllers\api\Driver\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

      // ============  Driver api ======================= 
    Route::controller(IndexController::class)->group(function () {

        Route::get('profile', 'profile');
        Route::post('update_profile', 'updateProfile');
        Route::post('update_vehicle_info', 'updateVehicle');
        Route::post('add_address', 'addAddress');
        Route::post('add_vehicle', 'addVehicle');
        Route::post('driver_orders', 'driverOrders');
        Route::post('driver_otp', 'driverOtp');
        Route::post('update_driver_email', 'updateDriverEmail');
        Route::post('update_driver_phone', 'updateDriverPhone');
        Route::post('update_driver_status', 'updateDriverStatus');
        Route::get('check_approve_driver', 'approveDriver');
        Route::get('check_driver_account', 'approveDriverAccount');
        Route::get('delete_account', 'deleteAccount');
        Route::get('driver_notification_list', 'notificationList');
        Route::post('driver_seen_notification', 'seenNotification');
    });

        // ============  Order api ======================= 
    Route::controller(OrderController::class)->group(function () {

        Route::get('track_orders/{id}', 'trackOrders');
        Route::post('get_orders', 'getOrders');
        Route::post('get_order_detail', 'getOrderDetail');
        Route::post('update_order_status', 'updateOrderStatus');
        Route::get('driver_stat', 'driverStat');
        Route::post('driver_active_order', 'driverActiveOrder');
        Route::post('order_history', 'orderHistory');
        Route::get('earning_history', 'earningHistory');



    });

            // ============  connected account api ======================= 
    Route::controller(AccountController::class)->group(function () {

        Route::get('account_list', 'accountList');
        Route::get('make_default/{id}', 'makeDefault');
        Route::get('delete_bank/{id}', 'deleteBank');
        Route::post('add_account', 'addAccount');
        Route::get('strip_connected_account', 'stripeConnectedAccount');
        Route::get('onboarding_complete', 'onboardingComplete');
        Route::get('account_retry/{account_id}', 'retryOnboarding');
        Route::get('delete_stripe_account', 'deleteAccount');

        // api for amount
        Route::get('available_balance', 'availableBalance');
        Route::post('withdraw_available_balance', 'withDrawAvailableBalance');
        

    });

});