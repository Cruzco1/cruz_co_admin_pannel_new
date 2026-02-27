<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DriverController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PayoutController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VehicleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\VehicleCategoryController;
use Illuminate\Support\Facades\Route;



// ====================== Dashboard ======================


Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('reject-driver-order', [DashboardController::class, 'rejectDriverOrder'])->name('reject-driver-order');
Route::get('reject-order-list/{driver_id}', [DashboardController::class, 'rejectOrderList'])->name('reject-order-list');



Route::get('notifications/{id}', 'DashboardController@notifications');

Route::resource('service', 'ServiceTypeController');

// ================= Driver ===================

Route::controller(DriverController::class)->group(function () {
    Route::get('driver', 'index')->name('driver.index');
    Route::get('driver/create', 'create')->name('driver.create');
    Route::post('driver', 'store')->name('driver.store');
    Route::get('send-email/{driver}', 'sendEmailView')->name('driver.send_email_to_driver_view');
    Route::post('send-notification-email', 'sendEmail')->name('driver.send_email');
    Route::get('driver/{driver}', 'show')->name('driver.show');
    Route::get('driver/{driver}/edit', 'edit')->name('driver.edit');
    Route::put('driver/{driver}', 'update')->name('driver.update');
    Route::delete('driver/{driver}', 'destroy')->name('driver.destroy');

    // Custom routes
    Route::get('pending/driver', 'pending')->name('driver.pending');
    Route::get('change_block_driver/{user}', 'change_block_status')->name('change_block_driver');
    Route::get('change_driver_active_status/{driver}', 'change_driver_active_status')->name('change_driver_active_status');
    Route::get('get_hourly_pay/{driver}', 'get_hourly_pay')->name('get_hourly_pay');
    Route::post('set_hourly_pay/{driver}', 'set_hourly_pay')->name('set_hourly_pay');
});


//  DRIVER CHANGES SECTION
Route::resource('driver-charges', 'DriverChargeController');


// ================= Setting ===================

Route::controller(SettingController::class)->group(function () {
    Route::get('settings', 'settings')->name('settings');
    Route::post('settings/update', 'update')->name('settings.update');

    // Terms & Conditions
    Route::get('terms-conditions', 'showTerms')->name('terms.show');
    Route::post('terms-conditions', 'storeTerms')->name('terms.store');

    // Privacy Policy
    Route::get('privacy-policy', 'showPrivacy')->name('privacy.show');
    Route::post('privacy-policy', 'storePrivacy')->name('privacy.store');
});


Route::controller(SettingController::class)->group(function () {
    Route::get('reason', 'index')->name('reasons');
    Route::post('reason', 'store')->name('reason.store');
    Route::post('reason/{reason_id}', 'delete')->name('reason.delete');
});


Route::prefix('vehicle')->controller(VehicleController::class)->group(function () {
    Route::get('/', 'index')->name('vehicle.index');
    Route::post('search/{vehicle}', 'search')->name('vehicle.search');
    Route::post('store', 'store')->name('vehicle.store');
    Route::post('update', 'update')->name('vehicle.update');
    Route::post('sort-update', 'updateOrder')->name('vehicle.sort.update');
    Route::delete('vehicle/{id}/delet:qae', 'destroy')->name('vehicle.destroy');
    Route::post('store-fare', 'storeFare')->name('vehicle.store-fare');
});

Route::prefix('category')->controller(CategoryController::class)->group(function () {
    Route::get('/', 'index')->name('category.index');
    Route::post('store', 'store')->name('category.store');
    Route::post('update', 'update')->name('category.update');
    Route::delete('category/{id}/delet:qae', 'destroy')->name('category.destroy');
    Route::get('category/{id}', 'updateStatus')->name('category.updatestatus');
});

Route::prefix('vehicle_category')->controller(VehicleCategoryController::class)->group(function () {
    Route::get('/', 'index')->name('vehicle_category.index');
    Route::post('search/{vehicle_category}', 'search')->name('vehicle_category.search');
    Route::post('store', 'store')->name('vehicle_category.store');
    Route::post('update', 'update')->name('vehicle_category.update');
    Route::post('sort-update', 'updateOrder')->name('vehicle_category.sort.update');
    Route::delete('vehicle_category/{id}/delet:qae', 'destroy')->name('vehicle_category.destroy');
});

// ==================== User =========================
Route::controller(UserController::class)->group(function () {
    Route::get('user', 'index')->name('user.index');
    Route::get('change_block_status/{user}', 'change_block_status')->name('change_block_status');
    Route::get('update_pending_amount/{user}', 'update_pending_amount')->name('user.update_pending_amount');
    Route::get('pending-price', 'pending_price')->name('pending_price');
    Route::get('user_orders_list/{user}', 'user_orders_list')->name('user.user_orders_list');
    Route::get('profile', 'profile')->name('profile');
    Route::post('profile/profile_update', 'profile_update')->name('profile_update');
    Route::get('user/{user}/edit', 'edit')->name('user.edit');
    Route::delete('user/{user}', 'destroy')->name('user.destroy');
    Route::put('user/{user}', 'update')->name('user.update');
});



// ==================== Order =========================
Route::controller(OrderController::class)->group(function () {
    // Order list & detail views
    Route::get('all_orders', 'all_orders')->name('all_orders');
    Route::get('ongoing_orders', 'ongoing_orders')->name('ongoing_orders');
    Route::get('complete_orders', 'complete_orders')->name('complete_orders');
    Route::get('pending_orders', 'pending_orders')->name('pending_orders');
    Route::get('schedule_orders', 'schedule_orders')->name('schedule_orders');
    Route::get('prepaire_orders', 'prepaire_orders')->name('prepaire_orders');
    Route::get('cancel_orders', 'cancel_orders')->name('cancel_orders');
    Route::get('order_detail/{id}', 'order_detail')->name('order_detail');
    Route::get('refund_order/{id}', 'refund_order')->name('refund_order');
    Route::get('order_driver_detail/{id}', 'order_driver_detail')->name('order_driver_detail');
    Route::get('show_order/{order}', 'show_order')->name('show_order');
    Route::get('show_order_page/{order}', 'show_order_page')->name('show_order_page');
    Route::get('print_order/{order?}', 'print_order')->name('print_order');
    Route::get('deliver_order/{order}', 'deliver_order')->name('deliver_order');
    Route::get('cancel_order/{order}', 'cancel_order')->name('cancel_order');
    Route::get('completed_order/{order}', 'completed_order')->name('completed_order');
    Route::get('order/delete/{id?}', 'delete')->name('delete_order');

    // Order products and items
    Route::get('order/delete-item/{id}', 'delete_item')->name('delete_item');
    Route::post('order/add_prod', 'add_prod')->name('add_prod_order');
    Route::get('product/status/{id}', 'status');

    // Order assignment and preparation
    Route::post('assign_order', 'assign_order')->name('assign_order');
    Route::post('assign_driver', 'assign_driver')->name('assign_driver');
    Route::post('prepaire_order', 'prepaire_order')->name('prepaire_order');
    Route::post('reassign_driver', 'reassign_driver')->name('reassign_driver');

    // History / records
    Route::get('order_product', 'order_product')->name('order_product');
    Route::get('order/history', 'order_history')->name('order_history');
});



//payouts
Route::get('restaurant_payout', 'PayoutController@restaurant_payout')->name('restaurant_payout');
Route::get('restaurant_transaction/{id}', 'PayoutController@restaurant_trans')->name('restaurant_trans');
Route::get('restaurant_transaction_status/{id}', 'PayoutController@restaurant_trans_status')->name('restaurant_trans_status');
Route::get('driver_payout', 'PayoutController@driver_payout')->name('driver_payout');
Route::get('driver_transaction/{id}', 'PayoutController@driver_trans')->name('driver_trans');
Route::get('driver_transaction_status/{id}', 'PayoutController@driver_trans_status')->name('driver_trans_status');
Route::get('driver_request_diamonds', 'PayoutController@requestDiamonds')->name('driver_req_diamond');
Route::post('driver_request_diamonds_payment', 'PayoutController@make_payment')->name('make_payment');
Route::get('driver_payment/{id}', 'PayoutController@payment')->name('payment');
Route::get('restaurant_earning_details/{id}', 'PayoutController@rest_details')->name('rest_details');
Route::get('driver_earning_details/{id}', 'PayoutController@driver_details')->name('driver_details');
Route::get('order/get_addon', 'OrderController@get_addon');


Route::controller(PayoutController::class)->group(function () {
    Route::get('store_earning', 'restaurant_earning')->name('restaurant_earning');
    Route::get('store_order_earning_list/{store}', 'store_order_earning_list')->name('store_order_earning_list');
    Route::get('driver_order_earning_list/{driver}', 'driver_order_earning_list')->name('driver_order_earning_list');
    Route::get('driver_earning', 'driver_earning')->name('driver_earning');
    Route::get('store_earning_histories', 'restaurant_earning_histories')->name('restaurant_earning_histories');
    Route::get('store_earning_histories_list/{store}', 'store_earning_histories_list')->name('store_earning_histories_list');
    Route::get('driver_earning_histories', 'driver_earning_histories')->name('driver_earning_histories');
    Route::get('connected_account', 'connected_account')->name('connected_account');
    Route::post('add_connected_account', 'add_connected_account')->name('add_connected_account');
    Route::get('invoice/{id}', 'invoice')->name('invoice');
});

//// earning history
Route::post('restaurant/paynow', 'PayoutController@paynow')->name('paynow');
Route::post('driver/paynow', 'PayoutController@driver_paynow')->name('driver_paynow');
Route::get('store_transactions/{id}', 'PayoutController@restaurant_transaction')->name('restaurant_transaction');
Route::get('store_trans_details/{id}', 'PayoutController@rest_trans_details')->name('rest_trans_details');
Route::get('driver_transactions/{id}', 'PayoutController@driver_transaction')->name('driver_transaction');
Route::get('driver_trans_details/{id}', 'PayoutController@driver_trans_details')->name('driver_trans_details');




