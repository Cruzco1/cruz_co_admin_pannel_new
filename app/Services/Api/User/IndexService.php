<?php

namespace App\services\Api\User;

use App\Models\User;
use App\Models\Order;
use App\Models\Rating;
use App\Models\Address;
use App\Models\Vehicle;
use App\Models\Setting;
use App\Models\VehicleCategory;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Category;


class Indexservice extends Controller
{

    // =============== Update User Profile Api : ==================
    public function updateUserProfile($request)
    {
        $user = User::find(auth()->user()->id);
        if ($user) {
            $user->first_name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->gender = $request->gender;

            $imagePath = null;
            if ($request->hasFile('image') && $request->file('image')->isValid()) {
                $imagePath = uploadFile($request->file('image'), 'user');
                $user->image = $imagePath;
            }
            $user->save();

            return $this->successResponse($user, 'User profile updated successfully.');
        }
        return $this->notFound('No User Found.');
    }

    // =============== Add User Adress Api : ==================
    public function addUserAddress($request)
    {
        $address = new Address();
        $address->user_id = auth()->user()->id;
        $address->title = $request->title;
        $address->latitude = $request->latitude;
        $address->longitude = $request->longitude;
        $address->complete_address = $request->complete_address;
        $address->save();

        return $this->successResponse($address, 'User address added successfully.');
    }

    // =============== update User Adress Api : ==================
    public function updateUserAddress($request)
    {
        $address = Address::where('id', $request->id)->first();

        if (!$address) {
            return $this->notFound('Address Not Found.');
        }

        $address->title = $request->title;
        $address->latitude = $request->latitude;
        $address->longitude = $request->longitude;
        $address->complete_address = $request->complete_address;

        $address->save();

        return $this->successResponse($address, 'User address updated successfully.');
    }

    // =============== home data Api : ==================
    public function getHomeData($request)
    {
        
    }

    // =============== vehicle list Api : ==================
    public function executesVehicleList()
    {
        // $vehicle = Vehicle::with('fare')->get();
        // return $this->successResponse($vehicle, 'vehicle list.');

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

    // =============== notification list Api : ==================
    public function executesNotificationList()
    {
        $notifications = Notification::where('user_id', auth()->user()->id)
            ->Where('is_seen', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return $this->successResponse($notifications, 'notification list.');

    }

    // =============== seen notification Api : ==================
    public function executesSeenNotification($request)
    {
        if($request->type = 'all'){
            Notification::where('user_id', auth()->user()->id)
            ->update(['is_seen' => 0]);
        }else{
            Notification::where('id', $request->id)
            ->update(['is_seen' => 0]);
        }
  
        return $this->successResponse(null, 'notification seen.');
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

    public function executesCategoryList()
    {
        $category = Category::where('status' , 1)->get();
        return $this->successResponse($category, 'category list.');
        
    }
}
