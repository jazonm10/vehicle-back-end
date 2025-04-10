<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ProductionSegment;
use App\Models\ProductionSegmentProcess;
use App\Models\ProductionSegmentProcessItem;

class ProductionSegmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ProductionSegment::truncate();
        ProductionSegmentProcess::truncate();
        $status = [
            [
                'name' => 'SUB-ASSEMBLY',
                'item' => [
                    'Holster',
                    'Cooling unit and motor pump',
                    'LCD Display',
                    'Stiffener',
                    'Right Pannel',
                    'Payment System',
                    'Left Panel',
                    'Door Panel',
                    'Display Fan',
                    'Busbar Bracket',
                    'Board Panel'
                ]
            ],
            [
                'name' => 'PRE-ASSEMBLY',
                'item' => [
                    'Station 1',
                    'Station 2',
                    'Station 3'
                ]
            ],
            [
                'name' => 'RAIN TEST',
                'item' => []
            ],
            [
                'name' => 'MAIN ASSEMBLY',
                'item' => [
                    'Station 1',
                    'Station 2',
                    'Station 3',
                    'Station 4',
                    'Station 5',
                    'Station 6'
                ]
            ],
            [
                'name' => 'IN PROCESS QC',
                'item' => []
            ],
            [
                'name' => 'EOL TEST',
                'item' => []
            ],
            [
                'name' => 'FINAL ASSEMBLY',
                'item' => []
            ],
            [
                'name' => 'FINAL QC',
                'item' => []
            ],
            [
                'name' => 'PACKING',
                'item' => []
            ]
        ];
        foreach ($status as $key=>$value) {
            // dd($value['name']);
            $segment = ProductionSegment::create([
                'name' => $value['name']
            ]);
            foreach ($value['item'] as $key1=>$value1) {
                $process = ProductionSegmentProcess::create([
                    'production_segment_id' => $segment->id,
                    'name' => $value1
                ]);
            }
        }
    }
}
