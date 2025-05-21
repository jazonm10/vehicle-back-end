<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\TorqueTool;

class TorqueToolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TorqueTool::truncate();
        $status = [
            [
                'name' => 'BTCPC21-Pr-PT007',
                'min' => 2,
                'max' => 2.2
            ],
            [
                'name' => 'BTCPC21-Pr-Tw023',
                'min' => 6,
                'max' => 8
            ],
            [
                'name' => 'BTCPC21-Pr-Tw031',
                'min' => 5,
                'max' => 6
            ],
            [
                'name' => 'BTCPC22-Pr-Tw031',
                'min' => 2,
                'max' => 3
            ],
            [
                'name' => 'BTCPC22-Pr-Tw034',
                'min' => 15,
                'max' => 16
            ],
            [
                'name' => 'BTCPC22-Pr-Tw069',
                'min' => 1.6,
                'max' => 2.5
            ],
            [
                'name' => 'BTCPC22-Pr-Tw079',
                'min' => 10,
                'max' => 12
            ],
            [
                'name' => 'BTCPC22-Pr-Tw122',
                'min' => 2,
                'max' => 2.2
            ]
        ];
        foreach ($status as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'min' => $value['min'],
                'max' => $value['max']
            ];
            TorqueTool::create($data);
        }
    }
}
