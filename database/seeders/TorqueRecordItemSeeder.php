<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Models\TorqueRecord;
use App\Models\TorqueRecordItem;
use App\Models\TorqueTool;


class TorqueRecordItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        TorqueRecordItem::truncate();
        TorqueRecord::truncate();
        TorqueTool::truncate();

        $torqueTemplates = [
            [
                'name' => 'TW1',
                'min' => 1.50,
                'max' => 2.50,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW2',
                'min' => 2.51,
                'max' => 4.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW3',
                'min' => 4.01,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW4',
                'min' => 4.01,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW5',
                'min' => 4.01,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW6',
                'min' => 4.01,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW7',
                'min' => 4.01,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW8',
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
            for ($r = 0; $r < 5; $r++) {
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
                        'min' => rand((int)($torque->min * 1), (int)($torque->max * 3)) / 3,
                        'max' => rand((int)($torque->max * 3), (int)($torque->max * 4)) / 4,
                        'value' => json_encode($values),
                        // 'average' => $average,
                        'created_at' => now($r)->addDays(5),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

    }
}
