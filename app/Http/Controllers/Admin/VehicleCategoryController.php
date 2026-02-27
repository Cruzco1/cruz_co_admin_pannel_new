<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VehicleCategory;
use Illuminate\Http\Request;

class VehicleCategoryController extends Controller
{
    // Display all vehicles
    public function index()
    {
        $vehicles = VehicleCategory::orderBy('id', 'desc')->get();
        return view('admin.vehicle.category_list', compact('vehicles'));
    }

    // Store new vehicle
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:vehicle_categories,type',
        ]);


        VehicleCategory::create([
            'type' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Vehicle category added successfully!');
    }

    

    // Delete vehicle
    public function destroy($id)
    {
        $vehicle = VehicleCategory::findOrFail($id);
        $vehicle->delete();

        return redirect()->back()->with('success', 'Vehicle category deleted successfully!');
    }

    public function update(Request $request)
    {
        
        $request->validate([
            'vehicle_category_id' => 'required',
            'vehicle_category_name'=>'required'
        ]);

        $vehicle = VehicleCategory::findOrFail($request->vehicle_category_id);
        $vehicle->type = $request->vehicle_category_name;
        $vehicle->save();

        return redirect()->back()->with('success', 'Vehicle category updated successfully!');
    }
    // Update sort order
    public function updateSort(Request $request)
    {
        $order = $request->input('order');

        foreach ($order as $item) {
            VehicleCategory::where('id', $item['id'])->update(['type' => $item['type']]);
        }

        return response()->json(['success' => true]);
    }
}