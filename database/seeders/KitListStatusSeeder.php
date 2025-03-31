<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KitListItemStatus;

class KitListStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KitListItemStatus::truncate();
        $status = [
            [
                'name' => 'PROCESSING',
                'description' => 'N/A',
                'color' => '#21BA45'
            ],
            [
                'name' => 'COMPLETED',
                'description' => 'N/A',
                'color' => '#fdd835'
            ],
            [
                'name' => 'INCOMPLETE',
                'description' => 'N/A',
                'color' => '#1e88e5'
            ]
        ];
        foreach ($status as $key=>$value) {
            $data = [
                'name' => $value['name'],
                'description' => $value['description'],
                'color' => $value['color']
            ];
            KitListItemStatus::create($data);
        }
    }
}
