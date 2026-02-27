<?php

use App\Http\Controllers\api\User\IndexController;
use App\Http\Controllers\api\User\OrderController;
use App\Http\Controllers\api\User\UserCardController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {

    // ============  User api =======================
    Route::controller(IndexController::class)->group(function () {
        Route::post('update_user_profile', 'updateProfile');
        Route::get('get_profile', 'getProfile');
        Route::post('add_user_address', 'addAddress');
        Route::get('get_address', 'getAddress');
        Route::post('update_address', 'updateAddress');
        Route::get('delete_address/{id}', 'deleteAddress');
        Route::get('vehicle_list', 'vehicleList');
        Route::get('notification_list', 'notificationList');
        Route::post('seen_notification', 'seenNotification');
        Route::get('category_list', 'categoryList');

    });


    // ============  user card api =======================
    Route::controller(UserCardController::class)->group(function () {
        Route::post('add_stripe_card', 'addStripeCard');
        Route::get('card_list', 'cardList');
        Route::get('set-default-card/{id}', 'setDefaultCard');
        Route::get('delete-card/{id}', 'deleteCard');
        Route::get('get-default-card', 'getDefaultCard');

    });

    // ============  Order api =======================
    Route::controller(OrderController::class)->group(function () {
        Route::post('place_order', 'placeOrder');
        Route::get('user_orders', 'userOrders');
        Route::get('track_order/{id}', 'trackOrder');
        Route::post('order_cost', 'orderCost');
        Route::post('search_order', 'searchOrder');
    });
});
