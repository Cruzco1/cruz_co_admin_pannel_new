<?php

namespace App\Services\admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleService extends Controller
{
    public function storeVehicle(Request $request)
    {
        $logoPath = null;
        if ($request->hasFile('logo') && $request->file('logo')->isValid()) {
            $logoPath = uploadFile($request->file('logo'), 'vehicle');
        }

        Vehicle::create([
            'name' => $request->name,
            'logo' => $logoPath,
        ]);
    }

}
