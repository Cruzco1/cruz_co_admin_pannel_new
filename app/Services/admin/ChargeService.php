<?php

namespace App\Services\admin;

use App\Http\Controllers\Controller;
use App\Models\Charge;
use App\Models\ChargesRestaurant;

class ChargeService extends Controller
{
    /**
     * Create a new class instance.
     */
     public function storeCharge(array $data)
    {
        Charge::create($data);

        return redirect()->route('admin.charge.index')->with('alert', [
            'type' => 'success',
            'message' => 'Charges Created Successfully',
        ]);
    }

    public function updateCharge(Charge $charge, array $data)
    {
        $charge->update($data);

        return redirect()->route('admin.charge.index')->with('alert', [
            'type' => 'success',
            'message' => 'Charges Updated Successfully',
        ]);
    }

    public function deleteCharge(Charge $charge)
    {
        $charge->delete();

        return redirect()->route('admin.charge.index')->with('alert', [
            'type' => 'success',
            'message' => 'Charges Deleted Successfully',
        ]);
    }


    public function store(array $data)
    {
        $charges = ChargesRestaurant::create($data);

        return redirect()->route('admin.delivery_charges')->with('alert', [
            'type' => 'success',
            'message' => 'Charges created successfully',
        ]);
    }

    public function update(int $id, array $data)
    {
        $charges = ChargesRestaurant::findOrFail($id);
        $charges->update($data);

        return redirect()->route('admin.delivery_charges')->with('alert', [
            'type' => 'success',
            'message' => 'Charges updated successfully',
        ]);
    }

    public function destroy(int $id)
    {
        $charges = ChargesRestaurant::findOrFail($id);
        $charges->delete();

        return redirect()->route('admin.delivery_charges')->with('alert', [
            'type' => 'success',
            'message' => 'Charges deleted successfully',
        ]);
    }










    public function __construct()
    {
        //
    }
}
