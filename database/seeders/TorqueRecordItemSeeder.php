<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Models\TorqueRecord;
use App\Models\TorqueRecordItem;

class TorqueRecordItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        TorqueRecordItem::truncate();
        TorqueRecord::truncate();
        $torqueTemplates = [
            [
                'name' => 'Low Torque',
                'min' => 1.50,
                'max' => 2.50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Medium Torque',
                'min' => 2.51,
                'max' => 4.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'High Torque',
                'min' => 4.01,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('torque_tools')->insert($torqueTemplates);

        // Get IDs for torque templates
        $torques = DB::table('torque_tools')->get();

        foreach ($torques as $torque) {
            for ($r = 0; $r < 100; $r++) {
                // 3) Create 100 torque_records for each template
                $recordId = DB::table('torque_records')->insertGetId([
                    'torque_id' => $torque->id,
                    'torque_name' => $torque->name,
                    'min' => $torque->min,
                    'max' => $torque->max,
                    'remarks' => "Auto-generated record {$r} for {$torque->name}",
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // 4) Add 3 child items per record
                for ($i = 0; $i < 3; $i++) {
                    $values = [
                        rand(10, 100) / 10,
                        rand(10, 100) / 10,
                        rand(10, 100) / 10
                    ];

                    // $average = array_sum($values) / count($values);

                    DB::table('torque_record_items')->insert([
                        'torque_record_id' => $recordId,
                        'min' => rand((int)($torque->min * 100), (int)($torque->max * 100)) / 100,
                        'max' => rand((int)($torque->max * 100), (int)($torque->max * 120)) / 100,
                        'value' => json_encode($values),
                        // 'average' => $average,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

    }
}
