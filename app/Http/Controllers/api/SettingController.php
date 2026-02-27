<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{

        // ============= privacy policy =================
    public function Policies()
    {
       $policy =  Setting::select('privacy_policy','terms_conditions')->first();
        return $this->successResponse($policy, 'policies detail.');
    }
}
