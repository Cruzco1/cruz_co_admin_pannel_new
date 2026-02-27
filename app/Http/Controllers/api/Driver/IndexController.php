<?php

namespace App\Http\Controllers\api\Driver;

use App\Models\User;
use App\Models\Order;
use App\Models\Driver;
use App\Models\Setting;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\Api\Driver\IndexService;
use App\Http\Requests\Api\Driver\AddAddressRequest;
use App\Http\Requests\Api\Driver\AddVehicleRequest;
use App\Http\Requests\Api\Driver\UpdateEmailRequest;
use App\Http\Requests\Api\Driver\UpdatePhoneRequest;
use App\Http\Requests\Api\Driver\UpdateProfileRequest;
use App\Http\Requests\Api\Driver\UpdateDriverVehicleRequest;
use App\Models\DriverAdress;
use App\Models\DriverVehicle;
use App\Models\DriverVehicleImages;
use App\Models\OrderImage;
use App\Models\OrderProofImage;
use App\Http\Requests\Api\Driver\DriverNotificationList;

class IndexController extends Controller
{
    protected $indexService;

    public function __construct(IndexService $indexService)
    {
        $this->indexService = $indexService;
    }

    // ============= profile api =================
    public function profile()
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->executeProfileData();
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

        // ============= update profile api =================
    public function updateProfile(UpdateProfileRequest $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->executeUpdateProfile($request);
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

        // ============= update driver status api =================
    public function updateStatus(Request $request)
    {
        $request->validate([
             'status' => 'required|string',
        ]);
        
        DB::beginTransaction();
        try {
            $response = $this->indexService->executeUpdateStatus($request);
            DB::commit();
            return $response;
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => "false",
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }

    }

        // ============= driver order api =================
    public function driverOrders()
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->executeDriverOrder();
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

        // ============= add driver address api =================
    public function addAddress(AddAddressRequest $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->executeAddAddress($request);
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

        // ============= add driver vehicle api =================
    public function addVehicle(AddVehicleRequest $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->executeAddVehicle($request);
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
    
        // ============= vehicle list api =================
    public function vehicleList()
    {
        $vehicles = Vehicle::with('fare')->get();
        $vehicleCategory = VehicleCategory::get();

        // Service fee get karo (single value)
        $serviceFee = Setting::value('service_fee');

        return $this->successResponse([
            'vehicles'    => $vehicles,
            'service_fee' => $serviceFee,
            'vehicle_category' => $vehicleCategory,
        ], 'Vehicle List.');
    }

        // ============= send otp api =================
    public function driverOtp(Request $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->executeOtpTODriver($request);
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

        // ============= update email api =================
    public function updateDriverEmail(UpdateEmailRequest $request)
    {
        $user =  User::with('driver.driverAddress' , 'driver.driverVehicle.vehicle','driver.driverVehicle.vehicleImages')->find(auth()->user()->id);
        if($user)
        {
            $user->email = $request->email;
            $user->save();
            return $this->successResponse($user, 'Email update successfully');
        }
        return $this->notFound('No account found with this email.');
    }

        // ============= update email api =================
    public function updateDriverPhone(UpdatePhoneRequest $request)
    {
        $user =  User::with('driver.driverAddress' , 'driver.driverVehicle.vehicle','driver.driverVehicle.vehicleImages')->find(auth()->user()->id);
        if($user)
        {
            $user->phone = $request->phone;
            $user->save();
            return $this->successResponse($user, 'Phone update successfully');
        }
        return $this->notFound('No account found.');
    }

        // ============= update driver status api =================
    public function updateDriverStatus(Request $request)
    {

        $request->validate([
            'status' => 'required',
        ]);

        $driver =  Driver::find(getCurrentDriver()->id);
        if($driver)
        {
            $driver->status = $request->status;
            $driver->save();
            return $this->successResponse($driver, 'Update Driver successfully');
        }
        return $this->notFound('No account found.');
    }

        // ============= approve driver api =================
    public function approveDriver()
    {
        $user =  User::find(auth()->user()->id);
        if($user)
        {
            if($user->is_verified == 1)
            {
                return $this->successResponse(null, 'Driver approved');  
            }else{
                return $this->successResponse(null, 'Driver not approved');  
            }
        }
    }

        // ============= approve driver account api =================
    public function approveDriverAccount()
    {
        $driver =  Driver::whereHas('userBankAccount')->find(getCurrentDriver()->id);
        if($driver){
            return $this->successResponse(null, 'Driver has account');  
        }else{
            return $this->successResponse(null, 'Driver has no account');  
        }
    }

        // ============= delete account api =================
    public function deleteAccount()
    {
        // try{

            DB::beginTransaction();
            $user = User::find(auth()->user()->id); 
            if (!$user) {
                return $this->notFound('No account found.');
            }

            if($user->type == 'driver') {
                $driver = $user->driver;
                $driverId = $driver->id;

                // Check & delete Driver Vehicle
                $hasVehicle = DriverVehicle::where('driver_id', $driverId)->exists();
                if ($hasVehicle) {
                    DriverVehicle::where('driver_id', $driverId)->delete();
                }

                // Check & delete Driver Vehicle Images
                $hasImages = DriverVehicleImages::where('driver_id', $driverId)->exists();
                if ($hasImages) {
                    DriverVehicleImages::where('driver_id', $driverId)->delete();
                }

                // Check & delete Driver Address
                $hasAddress = DriverAdress::where('driver_id', $driverId)->exists();
                if ($hasAddress) {
                    DriverAdress::where('driver_id', $driverId)->delete();
                }

                // Finally delete driver
                Driver::where('id', $driverId)->delete();
            }else{

                // Get all orders of user
                $orders = Order::where('user_id', $user->id)->get();
                
                foreach ($orders as $order) {
                    // Delete order images
                    OrderImage::where('order_id', $order->id)->delete();
                    OrderProofImage::where('order_id', $order->id)->delete();

                    // Delete order itself
                    $order->delete();
                }

            }
            // Finally delete the user
            $user->delete();
            DB::commit();
            return $this->successResponse(null, 'Account deleted successfully');
        // } catch (\Exception $e) {
        //     return response()->json([
        //         'status' => false,
        //         'code' => 500,
        //         'message' => $e->getMessage(),
        //     ], 500); 
        // }      
    }

       // ============= update vehicle api =================

    public function updateVehicle(UpdateDriverVehicleRequest $request)
    {
        DB::beginTransaction();
        try {
            $response = $this->indexService->executeUpdateVehicle($request);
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

            // notificaton list api 
    public function notificationList()
    {
        DB::beginTransaction();
        try {
            DB::commit();
            return $this->indexService->executesNotificationList();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'code' => 500,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function seenNotification(DriverNotificationList $request)
    {
        DB::beginTransaction();
        try {
            DB::commit();
            return $this->indexService->executesSeenNotification($request);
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
