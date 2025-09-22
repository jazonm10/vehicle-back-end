<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrderProcessCheckListStatus;

class ManufacturingOrderProcessCheckListStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManufacturingOrderProcessCheckListStatus::truncate();
        $status = [
            ['name' => 'OPEN',       'color' => '#3B82F6'], // blue-500
            ['name' => 'OK',         'color' => '#10B981'], // green-500
            ['name' => 'NO GOOD',    'color' => '#EF4444'], // red-500
            ['name' => 'CORRECTED',  'color' => '#6B7280']
        ];
        foreach ($status as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'description' => null,
                'color' => $value['color']
            ];
            ManufacturingOrderProcessCheckListStatus::create($data);
        }
    }
}
