<?php

namespace App\Services\admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Order;
use App\Models\DriverAdress;
use App\Models\DriverVehicle;
use App\Models\DriverVehicleImages;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Str;

class DriverService extends Controller
{
    /**
     * Create a new class instance.
     */

    public function getDriversWithPendingAssignedOrders()
    {
        $orders = Order::where('status', 'assign')
            ->where('assigned_at', '<=', now()->subMinute())
            ->get();

        $drivers = Driver::with('history', 'reject')->get();
        $date = Carbon::today()->subDays(30);

        // Total driver count
        $totalDriverCount = $drivers->count();


        // Total earnings
        $totalDriverEarnings = 20;

        return compact('orders', 'drivers', 'date', 'totalDriverCount', 'totalDriverEarnings');
    }


    public function getInactiveDrivers()
    {
        $orders = Order::where('status', 'assign')
            ->where('assigned_at', '<=', now()->subMinute())
            ->get();

        $drivers = Driver::with('history', 'reject')->get();
        $date = Carbon::today()->subDays(30);

        // Total driver count
        $totalDriverCount = $drivers->count();


        // Total earnings
        $totalDriverEarnings = 20;

        return compact('orders', 'drivers', 'date', 'totalDriverCount', 'totalDriverEarnings');
    }


    public function getPendingApprovalDrivers()
    {
        $drivers = Driver::where('approved', 0)
            ->with('history', 'reject')
            ->get();

        $date = Carbon::today()->subDays(30);

        return compact('drivers', 'date');
    }


    public function storeDriver(array $data): void
    {
        $userData = [
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'middle_name' => $data['middle_name'] ?? null,
            'email' => $data['email'],
            'phone' => Str::startsWith($data['phone'], '+') ? $data['phone'] : '+1' . $data['phone'],
            'password' => bcrypt($data['password']),
            'date_of_birth' => $data['dob'],
            'type' => 'driver',
        ];

        // ✅ Move image upload to user table
        if (!empty($data['image'])) {
            $userData['image'] = uploadFile($data['image'], 'user_images');
        }

        $user = User::create($userData);

        $driverData = [
            'user_id' => $user->id,
        ];

        // Handle license images (now separate fields)
        if (!empty($data['front_licence_image'])) {
            $driverData['front_licence_image'] = uploadFile($data['front_licence_image'], 'driver_licenses');
        }

        if (!empty($data['back_licence_image'])) {
            $driverData['back_licence_image'] = uploadFile($data['back_licence_image'], 'driver_licenses');
        }

        if (!empty($data['insurance_image'])) {
            $driverData['insurance_image'] = uploadFile($data['insurance_image'], 'driver_licenses');
        }

        $driver = Driver::create($driverData);

        DriverAdress::create([
            'driver_id' => $driver->id,
            'address' => $data['address'],
            'apartment' => $data['apt'] ?? null,
            'city' => $data['city'],
            'country' => $data['country'],
            'state' => $data['state'],
            'zip_code' => $data['zip_code'],
            'lat' => $data['latitude'],
            'lng' => $data['longitude'],
        ]);

        $driverVehicle = DriverVehicle::create([
            'driver_id' => $driver->id,
            'vehicle_id' => $data['vehicle_id'],
            'vehicle_number' => $data['vehicle_number'],
        ]);

        if (!empty($data['vehicle_images'])) {
            foreach ($data['vehicle_images'] as $image) {
                $path = uploadFile($image, 'vehicle_images');
                DriverVehicleImages::create([
                    'driver_id' => $driver->id,
                    'driver_vehicle_id' => $driverVehicle->id,
                    'vehicle_image' => $path,
                ]);
            }
        }
    }


    public function show($id)
    {
        $driver = Driver::with([
            'user',
            'driverAddress',
            'driverVehicle.vehicleImages'
        ])->findOrFail($id);


        $orders = Order::where('driver_id', $driver->id)
            ->with('user')
            ->latest()
            ->get();

        $payments = Order::where('driver_id', $driver->id)
            ->where('status', 'delivered')
            ->with('user')
            ->get();

        $totalDeliveries = $orders->count();
        $totalEarnings = $payments->sum('total');

        return view('admin.driver.show', compact('payments', 'driver', 'orders', 'totalDeliveries', 'totalEarnings'));
    }




    public function update(array $data, Driver $driver): void
    {
        $user = $driver->user;

        // Update user info
        $user->update([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'middle_name' => $data['middle_name'] ?? null,
            'phone' => Str::startsWith($data['phone'], '+') ? $data['phone'] : '+1' . $data['phone'],
            'email' => $data['email'],
            'date_of_birth' => $data['dob'],
        ]);

        // ✅ Update user profile image (not driver)
        if (!empty($data['image'])) {
            if (!empty($user->image)) {
                @unlink(public_path($user->image));
            }

            $user->update([
                'image' => uploadFile($data['image'], 'user_images'),
            ]);
        }

        // Remove old license images if requested
        if (!empty($data['removed_license_images'])) {
            $keys = explode(',', $data['removed_license_images']);
            $updates = [];

            if (in_array('front_licence_image', $keys)) {
                @unlink(public_path($driver->front_licence_image));
                $updates['front_licence_image'] = null;
            }

            if (in_array('back_licence_image', $keys)) {
                @unlink(public_path($driver->back_licence_image));
                $updates['back_licence_image'] = null;
            }

            if (!empty($updates)) {
                $driver->update($updates);
            }
        }

        // Upload new license images (now separate fields)
        if (!empty($data['front_licence_image'])) {
            if (!empty($driver->front_licence_image)) {
                @unlink(public_path($driver->front_licence_image));
            }
            $driver->update([
                'front_licence_image' => uploadFile($data['front_licence_image'], 'driver_licenses'),
            ]);
        }

        if (!empty($data['back_licence_image'])) {
            if (!empty($driver->back_licence_image)) {
                @unlink(public_path($driver->back_licence_image));
            }
            $driver->update([
                'back_licence_image' => uploadFile($data['back_licence_image'], 'driver_licenses'),
            ]);
        }

        if (!empty($data['insurance_image'])) {
            if (!empty($driver->insurance_image)) {
                @unlink(public_path($driver->insurance_image));
            }
            $driver->update([
                'insurance_image' => uploadFile($data['insurance_image'], 'driver_licenses'),
            ]);
        }

        // ✅ Update address
        if ($driver->driverAddress) {
            // If address exists, update it
            $driver->driverAddress()->update([
                'address'   => $data['address'],
                'apartment' => $data['apt'] ?? null,
                'city'      => $data['city'],
                'country'   => $data['country'],
                'state'     => $data['state'],
                'zip_code'  => $data['zip_code'],
                'lat'       => $data['latitude'],
                'lng'       => $data['longitude'],
            ]);
        } else {
            // Otherwise, create a new one
            $driver->driverAddress()->create([
                'address'   => $data['address'],
                'apartment' => $data['apt'] ?? null,
                'city'      => $data['city'],
                'country'   => $data['country'],
                'state'     => $data['state'],
                'zip_code'  => $data['zip_code'],
                'lat'       => $data['latitude'],
                'lng'       => $data['longitude'],
            ]);
        }


        // ✅ Update vehicle info
        $driverVehicle = $driver->driverVehicle()->first();

        if ($driverVehicle) {
            // Update existing driver vehicle
            $driverVehicle->vehicle_id = $data['vehicle_id'];
            $driverVehicle->vehicle_number = $data['vehicle_number'];
            $driverVehicle->save();
        } else {
            // Create new driver vehicle if not found
            $driverVehicle = new DriverVehicle();
            $driverVehicle->driver_id = $driver->id;
            $driverVehicle->vehicle_id = $data['vehicle_id'];
            $driverVehicle->vehicle_number = $data['vehicle_number'];
            $driverVehicle->save();
        }

        /* -----------------------------------
        ✅ Replace vehicle images
        ----------------------------------- */

        // 1️⃣ Delete all existing vehicle images for this vehicle
        $existingImages = DriverVehicleImages::where('driver_vehicle_id', $driverVehicle->id)->get();
        foreach ($existingImages as $img) {
            if (file_exists(public_path($img->vehicle_image))) {
                @unlink(public_path($img->vehicle_image));
            }
            $img->delete();
        }

        // 2️⃣ Upload new images (if provided)
        if (!empty($data['vehicle_images'])) {
            foreach ($data['vehicle_images'] as $image) {
                DriverVehicleImages::create([
                    'driver_id' => $driver->id,
                    'driver_vehicle_id' => $driverVehicle->id,
                    'vehicle_image' => uploadFile($image, 'vehicle_images'),
                ]);
            }
        }

    }




    public function deleteDriverByUserId(int $userId): void
    {
        $driver = Driver::where('user_id', $userId)->first();

        if (!$driver) {
            return;
        }

        // Delete license images
        if ($driver->front_licence_image && file_exists(public_path($driver->front_licence_image))) {
            @unlink(public_path($driver->front_licence_image));
        }

        if ($driver->back_licence_image && file_exists(public_path($driver->back_licence_image))) {
            @unlink(public_path($driver->back_licence_image));
        }

        // Delete vehicle images
        $vehicleImages = DriverVehicleImages::where('driver_id', $driver->id)->get();
        foreach ($vehicleImages as $image) {
            if ($image->vehicle_image && file_exists(public_path($image->vehicle_image))) {
                @unlink(public_path($image->vehicle_image));
            }
            $image->delete();
        }

        // Delete vehicle
        $driver->driverVehicle()->delete();

        // Delete address
        $driver->driverAddress()->delete();

        // Delete the driver
        $driver->delete();

        // Delete user image and user
        $user = $driver->user;
        if ($user && $user->image && file_exists(public_path($user->image))) {
            @unlink(public_path($user->image));
        }

        $user?->delete();
    }


    public function toggleStatusAndRespond(Driver $driver)
    {
        $driver->status = $driver->status === 'online' ? 'offline' : 'online';
        $driver->save();

        return redirect()->route('admin.driver.index')->with('alert', [
            'type' => 'success',
            'message' => 'Driver Status changed successfully!',
        ]);
    }

    public function setHourlyPay(Driver $driver, $hourlyPay): array
    {
        $driver->hourly_pay = $hourlyPay;
        $driver->save();

        return [
            'driver' => $driver,
            'alert' => [
                'type' => 'success',
                'message' => 'Driver hourly pay successfully updated.',
            ],
        ];
    }











    public function __construct()
    {
        //
    }
}
