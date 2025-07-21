<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrderSegmentStatus;

class ManufacturingOrderSegmentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManufacturingOrderSegmentStatus::truncate();
        $status = [
            [
                'name' => 'OPEN',
                'description' => 'N/A',
                'color' => '#21BA45'
            ],
            [
                'name' => 'ON PROCESS',
                'description' => 'N/A',
                'color' => '#fdd835'
            ],
            [
                'name' => 'COMPLETE',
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
            ManufacturingOrderSegmentStatus::create($data);
        }
    }
}
