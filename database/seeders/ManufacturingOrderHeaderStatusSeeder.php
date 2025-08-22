<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrderHeaderStatus;

class ManufacturingOrderHeaderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManufacturingOrderHeaderStatus::truncate();
        $status = [
            [
                'name' => 'Open',
                'description' => 'N/A',
                'color' => '#3B82F6'
            ],
            [
                'name' => 'On Process',
                'description' => 'N/A',
                'color' => '#F59E0B'
            ],
            [
                'name' => 'Completed',
                'description' => 'N/A',
                'color' => '#10B981'
            ]
        ];
        foreach ($status as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'description' => $value['description'],
                'color' => $value['color']
            ];
            ManufacturingOrderHeaderStatus::create($data);
        }
    }
}
