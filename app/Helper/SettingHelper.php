<?php
namespace App\Helper;
use App\Models\Setting;
class SettingHelper{
    public static function info()
    {
        return Setting::first();
    }
}
