<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ManufacturingOrderProcessType;

class ManufacturingOrderProcessTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ManufacturingOrderProcessType::truncate();
        $type = [
            ['name' => 'Operator'],
            ['name' => 'Quality Control'],
            ['name' => 'Testing']
        ];

        foreach ($type as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'description' => ''
            ];
            ManufacturingOrderProcessType::create($data);
        }
    }
}
