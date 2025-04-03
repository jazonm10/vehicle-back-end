<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KitListItemStatus;

class KitListItemStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        KitListItemStatus::truncate();
        $status = [
            [
                'name' => 'KITTED',
                'description' => 'N/A',
                'color' => '#21BA45'
            ],
            [
                'name' => 'COMPLETE',
                'description' => 'N/A',
                'color' => '#21BA45'
            ],
            [
                'name' => 'LACKING',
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
            KitListItemStatus::create($data);
        }
    }
}
