<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KitListReceivedItemStatus;

class KitListReceivedItemStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KitListReceivedItemStatus::truncate();
        $status = [
            [
                'name' => 'OPEN',
                'description' => 'N/A',
                'color' => '#21BA45'
            ],
            [
                'name' => 'COMPLETED',
                'description' => 'N/A',
                'color' => '#1e88e5'
            ],
            [
                'name' => 'LACKING',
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
            KitListReceivedItemStatus::create($data);
        }
    }
}
