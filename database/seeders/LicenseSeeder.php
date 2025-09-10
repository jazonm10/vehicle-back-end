<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\License;

class LicenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        License::truncate();

        $item = [
            [
                'name' => 'Left Panel',
                'license_no' => 'SUB-0000-LP'
            ],
            [
                'name' => 'Right Panel',
                'license_no' => 'SUB-0000-RP'
            ],
            [
                'name' => 'Holster',
                'license_no' => 'SUB-0000-H'
            ],
            [
                'name' => 'LCD Display',
                'license_no' => 'SUB-0000-LD'
            ],
            [
                'name' => 'Cooling Unit and Motor Pump',
                'license_no' => 'SUB-0000-CM'
            ],
            [
                'name' => 'Stiffener Bracket',
                'license_no' => 'SUB-0000-SB'
            ],
            [
                'name' => 'Payment System',
                'license_no' => 'SUB-0000-PS'
            ],
            [
                'name' => 'Door Panel',
                'license_no' => 'SUB-0000-DP'
            ],
            [
                'name' => 'Display Fan',
                'license_no' => 'SUB-0000-DF'
            ],
            [
                'name' => 'Busbar Bracket',
                'license_no' => 'SUB-0000-BB'
            ],
            [
                'name' => 'Board Panel',
                'license_no' => 'SUB-0000-BP'
            ]
        ];

        foreach ($item as $key => $value) {
            License::create($value);
        }
    }
}
