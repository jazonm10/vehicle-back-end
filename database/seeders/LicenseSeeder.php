<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\License;
use App\Models\LicenseType;

class LicenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        License::truncate();
        LicenseType::truncate();

        $type = [
            [
                'name' => 'Sub Assembly'
            ],
            [
                'name' => 'Pre Assembly'
            ],
            [
                'name' => 'Rain Test'
            ],
            [
                'name' => 'Main Assembly'
            ],
        ];

        foreach ($type as $t) {
            LicenseType::create($t);
        }

        $item = [
            [
                'name' => 'Left Panel',
                'license_no' => 'SUB-0000-LP',
                'license_type_id' => 1
            ],
            [
                'name' => 'Right Panel',
                'license_no' => 'SUB-0000-RP',
                'license_type_id' => 1
            ],
            [
                'name' => 'Holster',
                'license_no' => 'SUB-0000-H',
                'license_type_id' => 1
            ],
            [
                'name' => 'LCD Display',
                'license_no' => 'SUB-0000-LD',
                'license_type_id' => 1
            ],
            [
                'name' => 'Cooling Unit and Motor Pump',
                'license_no' => 'SUB-0000-CM',
                'license_type_id' => 1
            ],
            [
                'name' => 'Stiffener Bracket',
                'license_no' => 'SUB-0000-SB',
                'license_type_id' => 1
            ],
            [
                'name' => 'Payment System',
                'license_no' => 'SUB-0000-PS',
                'license_type_id' => 1
            ],
            [
                'name' => 'Door Panel',
                'license_no' => 'SUB-0000-DP',
                'license_type_id' => 1
            ],
            [
                'name' => 'Display Fan',
                'license_no' => 'SUB-0000-DF',
                'license_type_id' => 1
            ],
            [
                'name' => 'Busbar Bracket',
                'license_no' => 'SUB-0000-BB',
                'license_type_id' => 1
            ],
            [
                'name' => 'Board Panel',
                'license_no' => 'SUB-0000-BP',
                'license_type_id' => 1
            ],
            [
                'name' => 'Station 1',
                'license_no' => 'PRE-0000-S1',
                'license_type_id' => 2
            ],
            [
                'name' => 'Station 2',
                'license_no' => 'PRE-0000-S2',
                'license_type_id' => 2
            ],
            [
                'name' => 'Station 3',
                'license_no' => 'PRE-0000-S3',
                'license_type_id' => 2
            ],
            [
                'name' => 'Station 1',
                'license_no' => 'RAIN-0000-S1',
                'license_type_id' => 3
            ],
            [
                'name' => 'Station 1',
                'license_no' => 'MAIN-0000-S1',
                'license_type_id' => 4
            ],
            [
                'name' => 'Station 2',
                'license_no' => 'MAIN-0000-S2',
                'license_type_id' => 4
            ],
            [
                'name' => 'Station 3',
                'license_no' => 'MAIN-0000-S3',
                'license_type_id' => 4
            ],
            [
                'name' => 'Station 4',
                'license_no' => 'MAIN-0000-S4',
                'license_type_id' => 4
            ],
            [
                'name' => 'Station 5',
                'license_no' => 'MAIN-0000-S5',
                'license_type_id' => 4
            ],
            [
                'name' => 'Station 6',
                'license_no' => 'MAIN-0000-S6',
                'license_type_id' => 4
            ]
        ];

        foreach ($item as $key => $value) {
            License::create($value);
        }
    }
}
