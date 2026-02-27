<?php

namespace App\Services\admin;

use App\Http\Controllers\Controller;
use App\Models\Reason;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;


class SettingService extends Controller
{
    /**
     * Create a new class instance.
     */

    public function viewSettings()
    {
        $setting = Setting::first();
        return view('admin.setting', compact('setting'));
    }

    
    public function updateSettings(array $data, $logoFile = null, $faviconFile = null): RedirectResponse
    {
        $setting = Setting::first();

        if (!$setting) {
            $setting = Setting::create($data);
        } else {
            $setting->update($data);
        }

        // Upload logo
        if ($logoFile) {
            $logoPath = uploadFile($logoFile, 'setting'); // helper function
            $setting->logo = $logoPath;
        }

        // Upload favicon
        if ($faviconFile) {
            $faviconPath = uploadFile($faviconFile, 'setting'); // helper function
            $setting->favicon = $faviconPath;
        }

        $setting->save();
        
        return redirect()->route('admin.settings')->with('alert', [
            'type' => 'success',
            'message' => 'Updated Successfully',
        ]);
    }

     public function getAllReasons()
    {
        return Reason::all();
    }



    public function storeReason(array $data)
    {
        Reason::create($data);
        return [
            'alert-type' => 'success',
            'message' => 'Reason created successfully.',
        ];
    }

    public function deleteReason($reasonId)
    {
        Reason::where('id', $reasonId)->delete();
        return [
            'alert-type' => 'success',
            'message' => 'Reason deleted successfully.',
        ];
    }












     public function __construct()
    {
        //
    }
}
