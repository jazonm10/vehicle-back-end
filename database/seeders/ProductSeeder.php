<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductSegment;
use App\Models\ProductSegmentProcess;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::truncate();
        ProductSegment::truncate();
        ProductSegmentProcess::truncate();

        $product = Product::create([
            'description' => '50kW,Gen2, POWER MODULE,PWMJ11 TO AFEPFC/J1 Harness',
            'bom_item' => '123-321321',
            'bom_revision_number' => '00'
        ]);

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
            $segment = ProductSegment::create([
                'product_id' => $product->id,
                'name' => $value['name']
            ]);
            foreach ($value['item'] as $key1=>$value1) {
                $process = ProductSegmentProcess::create([
                    'product_segment_id' => $segment->id,
                    'name' => $value1
                ]);
            }
        }
    }
}
