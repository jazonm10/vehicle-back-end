<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ProductItems;

class ProductItemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        ProductItems::truncate();

        $product = [
            [
                'name' => '500A Dispenser Sub-Assemblies Description',
                'bom_item' => '201-0246-01',
                'product_code' => '500ADSD'
            ],
            [
                'name' => 'Gen 4 Tower, 180kW',
                'bom_item' => '201-0246-02',
                'product_code' => '200AGT'
            ],
            [
                'name' => 'L2',
                'bom_item' => '201-0246-03',
                'product_code' => '300AL2'
            ],
            [
                'name' => 'Gen 4 EA Dispenser Public Dispenser Gen 4 Tower',
                'bom_item' => '201-0246-04',
                'product_code' => '400AG4EA40'
            ],
            [
                'name' => 'Gen 4 Public EA Dispenser Gen 4.1 Tower',
                'bom_item' => '201-0246-05',
                'product_code' => '500AG4EA41'
            ]
        ];

        foreach ($product as $p) {
            ProductItems::create($p);
        }
    }
}
