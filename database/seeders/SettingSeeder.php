<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::create([
            'name' => 'Curz Co Service',
            'currency' => 'USD',
            'logo' => 'logo.png',
            'favicon' => 'favicon.ico',
            'radius' => 10,
            'firebase_api_key' => 'your-firebase-api-key',
            'firebase_server_key' => 'AAAAEub8qOI:APA91bFYQTun3KWP-fpnnvGi0QSXB-HFhFNpxhMTWwlTY-Vxe040ig7KQQtZ4XFcyV2MiDFr8_8z2QbIrqpejSp4MfpbotBJjdDkN2Tq8yO_elA1RMP55CwLCvSgMXnM8aBYmvAD4oFC',
            'firebase_database_url' => 'AAAAEub8qOI:APA91bFYQTun3KWP-fpnnvGi0QSXB-HFhFNpxhMTWwlTY-Vxe040ig7KQQtZ4XFcyV2MiDFr8_8z2QbIrqpejSp4MfpbotBJjdDkN2Tq8yO_elA1RMP55CwLCvSgMXnM8aBYmvAD4oFC',
            'google_api_key' => 'AIzaSyCBJ04dOS0wKNbQksxxZ47XvOtD06Vquco',
            'google_store_link' => 'https://play.google.com/store/apps/details?id=com.whatsapp',
            'apple_store_link' => 'https://apps.apple.com/us/app/whatsapp-messenger/i...',
            'facebook_link' => 'https://facebook.com/klozaa',
            'twitter_link' => 'https://twitter.com/klozaa',
            'youtube_link' => 'https://youtube.com/klozaa',
            'instagram_link' => 'https://instagram.com/klozaa',
            'order_prefix' => 'ORD',
        ]);
    }
}
