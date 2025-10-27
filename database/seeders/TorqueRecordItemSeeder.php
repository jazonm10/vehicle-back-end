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
                'min' => 2.00,
                'max' => 4.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW2',
                'min' => 2.00,
                'max' => 4.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW3',
                'min' => 4.00,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW4',
                'min' => 4.00,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW5',
                'min' => 4.00,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW6',
                'min' => 4.00,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW7',
                'min' => 4.00,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'TW8',
                'min' => 4.00,
                'max' => 6.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('torque_tools')->insert($torqueTemplates);

        // Get IDs for torque templates
        $torques = DB::table('torque_tools')->get();

        foreach ($torques as $torque) {
            for ($r = 0; $r < 30; $r++) {
                // 3) Create 100 torque_records for each template
                $recordId = DB::table('torque_records')->insertGetId([
                    'torque_id' => $torque->id,
                    'torque_name' => $torque->name,
                    'min' => $torque->min,
                    'max' => $torque->max,
                    'remarks' => "Auto-generated record {$r} for {$torque->name}",
                    'created_at' => now()->addDays($r),
                    'updated_at' => now(),
                ]);

                $min = $torque->min;
                $max = $torque->max;

                // $values = [
                //     rand($min, $max),
                //     rand($min, $max),
                //     rand($min, $max)
                // ];

                // DB::table('torque_record_items')->insert([
                //     'torque_record_id' => $recordId,
                //     'min' => $min,
                //     'max' => $max,
                //     'value' => json_encode($values),
                //     // 'average' => $average,
                //     // 'created_at' => now($r)->addDays(5),
                //     'created_at' => now()->addDays($r),
                //     'updated_at' => now(),
                // ]);

                for ($v = 0; $v < 9; $v++) {

                    $values = [
                        rand($min - 1, $max + 1),
                        rand($min - 1, $max + 1),
                        rand($min, $max)
                    ];

                    DB::table('torque_record_items')->insert([
                        'torque_record_id' => $recordId,
                        'min' => $min,
                        'max' => $max,
                        'value' => json_encode($values),
                        // 'average' => $average,
                        // 'created_at' => now($r)->addDays(5),
                        'created_at' => now()->addDays($r),
                        'updated_at' => now(),
                    ]);
                }



                $values = [
                    rand($min, $max),
                    rand($min, $max),
                    rand($min, $max)
                ];

                DB::table('torque_record_items')->insert([
                    'torque_record_id' => $recordId,
                    'min' => $min,
                    'max' => $max,
                    'value' => json_encode($values),
                    // 'average' => $average,
                    // 'created_at' => now($r)->addDays(5),
                    'created_at' => now()->addDays($r),
                    'updated_at' => now(),
                ]);

            }
        }

    }
}
