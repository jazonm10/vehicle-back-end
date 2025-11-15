<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrderProcessStatus;

class ManufacturingOrderProcessStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        ManufacturingOrderProcessStatus::truncate();
        $status = [
            ['name' => 'Open',       'color' => '#3B82F6'], // blue-500
            ['name' => 'Processing', 'color' => '#F59E0B'], // amber-500
            ['name' => 'Completed',  'color' => '#10B981'], // green-500
            ['name' => 'Pause',      'color' => '#6B7280'], // gray-500
            ['name' => 'Cancelled',  'color' => '#EF4444'], // red-500
            ['name' => 'On Hold',    'color' => '#EF4444'], // red-500
        ];

        foreach ($status as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'description' => $value['name'],
                'color' => $value['color']
            ];
            ManufacturingOrderProcessStatus::create($data);
        }
    }
}
