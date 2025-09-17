<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\License;
use App\Models\LicenseType;
use App\Models\LicenseProduct;
use App\Models\Department;

class LicenseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        License::truncate();
        LicenseType::truncate();
        LicenseProduct::truncate();
        Department::truncate();

        $product = [
            [
                'name' => 'Gen 4 Tower, 180kW'
            ],
            [
                'name' => 'L2'
            ],
            [
                'name' => 'Gen 4 EA Dispenser Public Dispenser Gen 4 Tower'
            ],
            [
                'name' => 'Gen 4 Public EA Dispenser Gen 4.1 Tower'
            ]
        ];

        foreach ($product as $p) {
            LicenseProduct::create($p);
        }

        $type = [
            [
                'name' => 'AP'
            ],
            [
                'name' => 'LI'
            ]
        ];

        foreach ($type as $t) {
            LicenseType::create($t);
        }

        $license = public_path() . "/license-template.json";
        $license = file_get_contents($license);
        $license = json_decode($license, true);

        foreach ($license as $key => $value) {
            $department = Department::where('name', $value['process_owner'])->first();

            if (!$department) {
                $department = Department::create([
                    'name' => $value['process_owner']
                ]);
            }

            License::create([
                'department_id' => $department->id,
                'name' => $value['process_description'],
                'license_type_id' => $value['license_type'],
                'code' => $value['license_code'],
                'training_requirements' => $value['training_requirements'],
                'license_approval_requirements' => $value['license_approval_requirements']
            ]);
        }
    }
}
