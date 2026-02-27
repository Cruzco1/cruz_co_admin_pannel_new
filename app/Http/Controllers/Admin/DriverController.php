<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\StoreDriverRequest;
use App\Http\Requests\Admin\UpdateDriverRequest;
use App\Models\Driver;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\admin\DriverService;
use Illuminate\Support\Facades\Storage;
use App\Mail\DriverNotification;
use Illuminate\Support\Facades\Mail;

class DriverController extends Controller
{
    protected $driverService;

    public function __construct(DriverService $driverService)
    {
        $this->driverService = $driverService;
    }

    public function index()
    {
        $data = $this->driverService->getDriversWithPendingAssignedOrders();
        return view('admin.driver.index', $data);
    }

     public function inactiveDriver()
    {
        $data = $this->driverService->getInactiveDrivers();
        return view('admin.driver.index', $data);
    }
    
    public function pending()
    {
        $data = $this->driverService->getPendingApprovalDrivers();
        return view('admin.driver.pending', $data);
    }



    public function create()
    {
        $vehicle = Vehicle::all();

        return view('admin.driver.create', compact('vehicle'));

    }



    public function store(StoreDriverRequest $request)
    {
        DB::beginTransaction();

        try {
            $this->driverService->storeDriver($request->all());
            DB::commit();

            return redirect()->route('admin.driver.index')->with('alert', [
                'type' => 'success',
                'message' => 'Driver Created Successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Driver creation failed: ' . $e->getMessage());

            return back()->withInput()->with('alert', [
                'type' => 'error',
                'message' => 'Error creating driver. Please try again.',
            ]);
        }
    }


    public function show(Driver $driver)
    {
        return $this->driverService->show($driver->id);
    }

    public function edit(Driver $driver)
    {
        $driver->load([
            'user',
            'driverAddress',
            'driverVehicle.vehicleImages'
        ]);

        $vehicle = Vehicle::all(); // Get list of available vehicles

        return view('admin.driver.edit', compact('driver', 'vehicle'));
    }



    public function update(UpdateDriverRequest $request, Driver $driver)
    {
        DB::beginTransaction();
        try {
            $this->driverService->update($request->all(), $driver);
            DB::commit();
            return redirect()->route('admin.driver.index')->with('alert', [
                'type' => 'success',
                'message' => 'Driver Updated Successfully'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('alert', [
                'type' => 'error',
                'message' => 'Driver update failed: ' . $e->getMessage()
            ]);
        }
    }



    public function destroy(Driver $driver)
    {
        DB::beginTransaction();

        try {
            $this->driverService->deleteDriverByUserId($driver->user_id);

            DB::commit();

            return redirect()->route('admin.driver.index')->with('alert', [
                'type' => 'success',
                'message' => 'Driver successfully deleted',
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);
            return redirect()->back()->withErrors('Failed to delete driver. Please try again.');
        }
    }


    public function change_driver_active_status(Driver $driver)
    {
        return $this->driverService->toggleStatusAndRespond($driver);

    }


    public function get_hourly_pay(Driver $driver)
    {
        return view('admin.driver.set_hourly_pay')->with('driver', $driver);
    }

    public function set_hourly_pay(Driver $driver, Request $request)
    {
        $request->validate([
            'hourly_pay' => 'required',
        ]);

        $response = $this->driverService->setHourlyPay($driver, $request->hourly_pay);

        return redirect()->route('driver.index')->with('alert', $response['alert']);
    }

    public function change_block_status(User $user)
    {
       $driver =  Driver::where('user_id',$user->id)->first();
       if($driver->approved == 1)
       {
            $driver->approved = 0;
       }else{
            $driver->approved = 1;
       }
       $driver->save();
        return redirect()->back();
    }

    public function sendEmailView($id)
    {
        $user =  User::find($id);
        return view('admin.driver.send_email',compact('user'));
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($request->user_id);

        Mail::to($user->email)->send(new DriverNotification($user , $request->description));
        
        return redirect()->route('admin.driver.index')->with('alert', [
            'type' => 'success',
            'message' => 'Email sent successfully to the driver.',
        ]);
    }

}

