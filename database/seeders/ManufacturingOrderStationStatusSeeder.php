<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrderStationStatus;

class ManufacturingOrderStationStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManufacturingOrderStationStatus::truncate();
        $status = [
            [
                'name' => 'OPEN',
                'description' => 'N/A',
                'color' => '#21BA45'
            ],
            [
                'name' => 'ABI',
                'description' => 'N/A',
                'color' => '#fdd835'
            ],
            [
                'name' => 'DONE',
                'description' => 'N/A',
                'color' => '#002855'
            ],
            [
                'name' => 'PROCESSING',
                'description' => 'N/A',
                'color' => '#fdd835'
            ]
        ];
        foreach ($status as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'description' => $value['description'],
                'color' => $value['color']
            ];
            ManufacturingOrderStationStatus::create($data);
        }
    }
}
