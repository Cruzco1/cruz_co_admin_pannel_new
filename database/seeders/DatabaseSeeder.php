<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@gmail.com',
            'gender' => 'Male',
            'password' => Hash::make('12345678'),
            'device_token' => Str::random(60),
            'phone' => '9876543210',
            'image' => null,
            'is_verified' => true,
            'type' => 'admin',
        ]);

        $this->call([
            SettingSeeder::class,
        ]);

    }
}
