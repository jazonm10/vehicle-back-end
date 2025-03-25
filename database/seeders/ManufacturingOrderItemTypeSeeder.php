<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrderItemStatus;

class ManufacturingOrderItemTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManufacturingOrderItemStatus::truncate();
        $status = [
            [
                'name' => 'PICKED',
                'description' => 'N/A',
                'color' => '#21BA45'
            ],
            [
                'name' => 'USED',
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
            ManufacturingOrderItemStatus::create($data);
        }
    }
}
