<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EmployeeLicenseStatus;

class EmployeeLicenseStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EmployeeLicenseStatus::truncate();
        $status = [
            [
                'name' => 'CREATED',
                'description' => 'N/A',
                'color' => '#21BA45'
            ],
            [
                'name' => 'RENEW',
                'description' => 'N/A',
                'color' => '#21BA45'
            ]
        ];
        foreach ($status as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'description' => $value['description'],
                'color' => $value['color']
            ];
            EmployeeLicenseStatus::create($data);
        }
    }
}
