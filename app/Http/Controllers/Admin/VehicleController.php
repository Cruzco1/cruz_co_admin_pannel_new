<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Http\Requests\Admin\VehicleRequest;
use App\Services\admin\VehicleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VehicleController extends Controller
{
    protected $service;

    public function __construct(VehicleService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $vehicles = Vehicle::with('fare')->get();
        return view('admin.vehicle.index', compact('vehicles'));
    }

    public function store(VehicleRequest $request)
    {
        try {
            DB::beginTransaction();

            $this->service->storeVehicle($request);

            DB::commit();

            return redirect()->route('admin.vehicle.index')->with('alert', [
                'type' => 'success',
                'message' => 'Vehicle created successfully',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->serverError($e->getMessage());
        }
    }

    public function destroy($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        $vehicle->delete();

        return redirect()->route('admin.vehicle.index')->with('alert', [
            'type' => 'success',
            'message' => 'Vehicle successfully deleted',
        ]);
    }

    public function storeFare(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'base_fare' => 'required|numeric',
            'distance_unit' => 'required|string',
            'time_unit' => 'required|string',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            $logo = uploadFile($request->file('logo'), 'vehicle');
            $vehicle->logo = $logo;
        }
        $vehicle->name = $request->vehicle_name;
        $vehicle->save();
        $vehicle->fare()->updateOrCreate(
            ['vehicle_id' => $vehicle->id],
            [
                'base_fare' => $request->base_fare,
                'distance_unit' => $request->distance_unit,
                'time_unit' => $request->time_unit,
                'driver_commission' => $request->driver_commission,
            ]
        );

        return redirect()->route('admin.vehicle.index')->with('alert', [
            'type' => 'success',
            'message' => 'Vehicle fare updated successfully',
        ]);
    }

}
