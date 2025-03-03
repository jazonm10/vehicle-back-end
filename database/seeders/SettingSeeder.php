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
            'name' => 'BTC Power Cebu Inc.',
            'address' => 'MEPZ1 Main Rd, MEPZ 1, Lapu-Lapu City, Cebu',
            'contact' => '(032) 383 9299',
            'tin_number' => '',
            'license_key' => '',
            'logo_link' => ''
        ]);
    }
}
