<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductSegment;
use App\Models\ProductSegmentStation;
use App\Models\ProductSegmentProcess;
use App\Models\ProductSegmentSubProcess;
use App\Models\ProductSegmentProcessCheckList;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::truncate();
        ProductSegment::truncate();
        ProductSegmentStation::truncate();
        ProductSegmentProcess::truncate();
        ProductSegmentSubProcess::truncate();
        ProductSegmentProcessCheckList::truncate();

        $product = public_path() . "/product.json";
        $product = file_get_contents($product);
        $product = json_decode($product, true);

        foreach ($product as $key=>$value) {
            $product_template = Product::create([
                'product_item_id' => 1,
                'description' => $value['description'],
                'bom_item' => '201-0246-0' . ($key + 1),
                'product_code' => $value['product_code'],
                'bom_revision_number' => '01'
            ]);

            $segment = $value['segment'];

            foreach ($segment as $key=>$val) {
                $product_segment = ProductSegment::create([
                    'product_id' => $product_template->id,
                    'name' => $val['name'],
                    'sequence_number' => $key + 1
                ]);

                $station = $val['station'];
                foreach ($station as $valKey=>$valStation) {
                    $product_station = ProductSegmentStation::create([
                        'product_segment_id' => $product_segment->id,
                        'name' => $valStation['name'],
                        'product_code' => $valStation['product_code'],
                        'description' => '',
                        'is_serial' => $valStation['product_code'] ? 1 : 0,
                        'sequence_number' => $valKey + 1
                    ]);
                    $process = $valStation['process'];
                    foreach ($process as $key=>$v) {
                        $product_process = ProductSegmentProcess::create([
                            'product_segment_station_id' => $product_station->id,
                            'name' => $v['name'],
                            'is_quality' => $v['is_quality'] ?? 0
                        ]);
                        $checkList = $v['check_list'];
                        foreach ($checkList as $keyCheckList=>$valCheckList) {
                            ProductSegmentProcessCheckList::create([
                                'product_segment_process_id' => $product_process->id,
                                'check_items' => $valCheckList
                            ]);
                        }
                        $sub_process = $v['sub_process'];
                        foreach ($sub_process as $keySubProcess=>$valSubProcess) {
                            $product_sub_process = ProductSegmentSubProcess::create([
                                'product_segment_process_id' => $product_process->id,
                                'name' => $valSubProcess['name'],
                                'ipn_number' => $valSubProcess['ipn_number'],
                                'serial_quantity' => $valSubProcess['serial_quantity'],
                                'is_kit_list' => $valSubProcess['is_kit_list'] ?? 0,
                                'is_torque' => $valSubProcess['is_torque'] ?? 0,
                                'is_serial' => 1,
                                'description' => '',
                                'is_active' => 1
                            ]);

                            $product_sub_process->product_segment_sub_process_internal_part_numbers()->create([
                                'product_segment_sub_process_id' => $product_sub_process->id,
                                'ipn_number' => $valSubProcess['ipn_number'],
                                'description' => $valSubProcess['name']
                            ]);

                            // $internal_part_number = $valSubProcess['internal_part_number'];
                            // foreach ($internal_part_number as $keyInternalPartNumber=>$valInternalPartNumber) {
                            //     $product_sub_process->product_segment_sub_process_internal_part_numbers()->create([
                            //         'product_segment_sub_process_id' => $product_sub_process->id,
                            //         'ipn_number' => $valInternalPartNumber['ipn_number'],
                            //         'description' => $valInternalPartNumber['description']
                            //     ]);
                            // }

                            // $torque = $valSubProcess['torque'];
                            // foreach ($torque as $keyTorque=>$valTorque) {
                            //     $product_sub_process->product_segment_sub_process_torques()->create([
                            //         'product_segment_sub_process_id' => $product_sub_process->id,
                            //         'torque_name' => $valTorque['name'],
                            //         'min' => $valTorque['min'],
                            //         'max' => $valTorque['max']
                            //     ]);
                            // }

                        }
                    }
                }


            }
        }
    }
}
