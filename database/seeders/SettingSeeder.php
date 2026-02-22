<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::truncate();
        Setting::create([
            'name' => 'Your Company Name',
            'address' => 'Your Company Address',
            'contact' => 'Your Company Contact Number',
            'tin_number' => '',
            'license_key' => '',
            'logo_link' => ''
        ]);
    }
}
