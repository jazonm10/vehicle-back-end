<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrderStatus;

class ManufacturingOrderStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManufacturingOrderStatus::truncate();
        $status = [
            [
                'name' => 'OPEN',
                'description' => 'N/A',
                'color' => '#e53935'
            ],
            [
                'name' => 'SUB-ASSEMBLY',
                'description' => 'N/A',
                'color' => '#ef5350'
            ],
            [
                'name' => 'PRE-ASSEMBLY',
                'description' => 'N/A',
                'color' => '#fb8c00'
            ],
            [
                'name' => 'RAIN TEST',
                'description' => 'N/A',
                'color' => '#fdd835'
            ],
            [
                'name' => 'MAIN ASSEMBLY',
                'description' => 'N/A',
                'color' => '#ffee58'
            ],
            [
                'name' => 'IN-STATION QC',
                'description' => 'N/A',
                'color' => '#c0ca33'
            ],
            [
                'name' => 'EOL TEST',
                'description' => 'N/A',
                'color' => '#9ccc65'
            ],
            [
                'name' => 'FINAL ASSEMBLY',
                'description' => 'N/A',
                'color' => '#66bb6a'
            ],
            [
                'name' => 'FINAL QC',
                'description' => 'N/A',
                'color' => '#43a047'
            ],
            [
                'name' => 'PACKING',
                'description' => 'N/A',
                'color' => '#2e7d32'
            ]
        ];
        foreach ($status as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'description' => $value['description'],
                'color' => $value['color']
            ];
            ManufacturingOrderStatus::create($data);
        }
    }
}
