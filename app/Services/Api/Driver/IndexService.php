<?php

namespace App\Services\Api\Driver;
use App\Models\User;
use App\Mail\SendOtp;
use App\Models\Order;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Models\Notification;
use App\Models\DriverAdress;
use App\Models\DriverVehicle;
use App\Models\DriverVehicleImages;
use App\Models\VehicleCategory;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class IndexService extends Controller {


        // ============= get profile service =================
    public function executeProfileData()
    {
        $user=User::with('driver.driverAddress' , 'driver.driverVehicle.vehicle','driver.driverVehicle.vehicleImages')->find(auth()->user()->id);
        $user->token = null;
        $user->vehicleList = Vehicle::get();
        $user->vehicleCategoryList = VehicleCategory::get();
        return $this->successResponse($user, 'Driver Profile.');

    }

        // ============= update profile service =================
    public function executeUpdateProfile($request)
    {
        $driver = User::where('type', 'driver')->find(auth()->user()->id);

        if (!$driver) {
            return $this->forbidden('Driver not found');
        }

        // ✅ Safe updates — only overwrite if request has the field
        $driver->first_name = $request->filled('first_name') ? $request->first_name : $driver->first_name;
        $driver->last_name = $request->filled('last_name') ? $request->last_name : $driver->last_name;
        $driver->middle_name = $request->filled('middle_name') ? $request->middle_name : $driver->middle_name;
        $driver->date_of_birth = $request->filled('date_of_birth') ? $request->date_of_birth : $driver->date_of_birth;
        $driver->phone = $request->filled('phone') ? $request->phone : $driver->phone;

        // ✅ Only update image if uploaded
        if ($request->hasFile('image')) {
            $imagePath = uploadFile($request->file('image'), 'driver_images');
            $driver->image = $imagePath;
        }

        $driver->save();

        // ✅ Return updated driver with relationships
        $user = User::with([
            'driver.driverAddress',
            'driver.driverVehicle.vehicle',
            'driver.driverVehicle.vehicleImages'
        ])->where('type', 'driver')->find($driver->id);

        $user->token = null;

        return $this->successResponse($user, 'Driver Profile updated successfully.');
    }


    // ============= update driver status service =================
    public function executeUpdateStatus($request)
    {
        $driver = Driver::find(getCurrentDriver()->id);
        if($driver)
        {
            $driver->status = $request->status;
            $driver->save();

            return $this->successResponse(null, 'Driver status updated successfully.');
        }
    }

    // ============= add driver address service =================
    public function executeAddAddress($request)
    {
        $address = DriverAdress::where('driver_id', getCurrentDriver()->id)->first();
        if(!$address){

            $driverAddress =  new DriverAdress();
            $driverAddress->driver_id = getCurrentDriver()->id;
            $driverAddress->address = $request->address;
            $driverAddress->apartment = $request->apartment;
            $driverAddress->city = $request->city;
            $driverAddress->lat = $request->lat;
            $driverAddress->lng = $request->lng;
            $driverAddress->country = $request->country;
            $driverAddress->zip_code = $request->zip_code;
            $driverAddress->state = $request->state;
            $driverAddress->lat = $request->lat;
            $driverAddress->lng = $request->lng;
            $driverAddress->save();
        }
        $user =  User::with('driver.driverAddress' , 'driver.driverVehicle.vehicle','driver.driverVehicle.vehicleImages')->find(auth()->user()->id);
        $user->token = null;
        return $this->successResponse($user, 'Driver address added successfully.');
    }
    
    // ============= add driver vehicle service =================
    public function executeAddVehicle($request)
    {
        $driverId = getCurrentDriver()->id;

        // ✅ Save the driver vehicle
        $driverVehicle = new DriverVehicle();
        $driverVehicle->driver_id = $driverId;
        $driverVehicle->vehicle_id = $request->vehicle_id;
        $driverVehicle->vehicle_number = $request->vehicle_number;
        $driverVehicle->vehicle_category_id = $request->vehicle_category_id;
        $driverVehicle->save();

        // ✅ Save multiple uploaded vehicle images
        if ($request->hasFile('vehicle_images')) {
            foreach ($request->file('vehicle_images') as $image) {
                $imagePath = uploadFile($image, 'driver_images');

                $driverVehicleImages = new DriverVehicleImages();
                $driverVehicleImages->driver_id = $driverId;
                $driverVehicleImages->driver_vehicle_id = $driverVehicle->id;
                $driverVehicleImages->vehicle_image = $imagePath;
                $driverVehicleImages->save();
            }
        }

        // ✅ Save license images
        $driver = Driver::find($driverId);
        if ($driver) {
            if ($request->hasFile('front_licence_image')) {
                $driver->front_licence_image = uploadFile($request->file('front_licence_image'), 'driver_images');
            }

            if ($request->hasFile('back_licence_image')) {
                $driver->back_licence_image = uploadFile($request->file('back_licence_image'), 'driver_images');
            }

            if ($request->hasFile('insurance_image')) {
                $driver->insurance_image = uploadFile($request->file('insurance_image'), 'driver_images');
            }

            $driver->save();
        }

        $user = User::with('driver.driverAddress' , 'driver.driverVehicle.vehicle','driver.driverVehicle.vehicleImages')->find(auth()->user()->id);
        $user->token = null;
        return $this->successResponse($user, 'Driver vehicle added successfully.');
    }

    // ============= driver order service =================
    public function executeDriverOrder()
    {
        $orders = Order::where('driver_id', getCurrentDriver())->get();
        return $this->successResponse($orders, 'Order list.');
    }

    // ============= driver email update service =================
    public function executeOtpTODriver($request)
    {
        $otp = rand(444444,555555);
        $user = User::where('type','driver')->where('email', $request->email)->first();
        if($user)
        {
            $user->otp_code = $otp;
            $user->save();
            
            Mail::to($request->email)->send(new SendOtp($user));
            return $this->successResponse($user, 'Otp Send successfully');
        }
        return $this->notFound('No account found with this email.');
    }

    // ============= driver vehicle update service =================
    public function executeUpdateVehicle($request)
    {
        $driver = Driver::find(getCurrentDriver()->id);
        if($driver)
        {
            $driverVehicle = DriverVehicle::where('driver_id', getCurrentDriver()->id)->first();
            if($driverVehicle){
                $driverVehicle->vehicle_id = $request->vehicle_id ? $request->vehicle_id : $driverVehicle->vehicle_id;
                $driverVehicle->vehicle_number = $request->vehicle_number ? $request->vehicle_number : $driverVehicle->vehicle_number;
                $driverVehicle->vehicle_category_id = $request->vehicle_category_id ? $request->vehicle_category_id : $driverVehicle->vehicle_category_id;
                $driverVehicle->save();
            }

            if ($request->hasFile('vehicle_images')) {
                DriverVehicleImages::where('driver_id', getCurrentDriver()->id)->delete();
                foreach ($request->file('vehicle_images') as $image) {
                    $imagePath = uploadFile($image, 'driver_images');

                    $driverVehicleImages = new DriverVehicleImages();
                    $driverVehicleImages->driver_id = $driver->id;
                    $driverVehicleImages->driver_vehicle_id = $driverVehicle->id;
                    $driverVehicleImages->vehicle_image = $imagePath;
                    $driverVehicleImages->save();
                }
            }

            if ($request->hasFile('front_licence_image')) {
                $driver->front_licence_image = uploadFile($request->file('front_licence_image'), 'driver_images');
            }

            if ($request->hasFile('back_licence_image')) {
                $driver->back_licence_image = uploadFile($request->file('back_licence_image'), 'driver_images');
            }

            if ($request->hasFile('insurance_image')) {
                $driver->insurance_image = uploadFile($request->file('insurance_image'), 'driver_images');
            }

            $driver->save();

            return $this->successResponse(null, 'Driver vehicle info updated successfully.');
        }
        return $this->notFound('No account found.');
    }

        // =============== notification list Api : ==================
    public function executesNotificationList()
    {
        $notifications = Notification::where('driver_id', getCurrentDriver())
            ->Where('is_seen', 1)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return $this->successResponse($notifications, 'notification list.');
    }

    // =============== seen notification Api : ==================
    public function executesSeenNotification($request)
    {
        if($request->type = 'all'){
            Notification::where('driver_id', getCurrentDriver())
            ->update(['is_seen' => 0]);
        }else{
            Notification::where('id', $request->id)
            ->update(['is_seen' => 0]);
        }
  
        return $this->successResponse(null, 'notification seen.');
    }
}