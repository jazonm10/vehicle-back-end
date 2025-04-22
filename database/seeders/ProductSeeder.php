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

        $product = public_path() . "/product.json";
        $product = file_get_contents($product);
        $product = json_decode($product, true);

        foreach ($product as $key=>$value) {
            $product_template = Product::create([
                'description' => $value['description'],
                'bom_item' => ' 201-0246-01 ',
                'bom_revision_number' => ''
            ]);

            $segment = $value['segment'];

            foreach ($segment as $key=>$val) {
                $product_segment = ProductSegment::create([
                    'product_id' => $product_template->id,
                    'name' => $val['name']
                ]);
                $process = $val['process'];
                foreach ($process as $key=>$v) {
                    $product = ProductSegmentProcess::create([
                        'product_segment_id' => $product_segment->id,
                        'name' => $v,
                        'description' => '',
                        'is_active' => 0
                    ]);
                }
            }
        }
    }
}
