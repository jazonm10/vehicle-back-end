<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderStation;
use App\Models\ManufacturingOrderProcess;
use App\Models\ManufacturingOrderSubProcess;
use App\Models\ManufacturingOrderProcessDuration;
use App\Models\ManufacturingOrderProcessCheckList;
use App\Models\ManufacturingOrderProcessCheckListLog;
use App\Models\KitItemSerialNumber;
use App\Models\ManufacturingOrderSerial;
use App\Models\TorqueRecord;
use App\Models\TorqueRecordItem;

use App\Models\ManufacturingOrderSubProcessInternalPartNumber;
use App\Models\ManufacturingOrderSubProcessTorque;

use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

use Carbon\Carbon;

class ManufacturingOrderProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $manufacturing_order_station_id = $request->input('manufacturing_order_station_id');

        $respond = ManufacturingOrderProcess::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($manufacturing_order_station_id) {
            $respond->where('manufacturing_order_station_id', $manufacturing_order_station_id);
        }

        return $respond->with(['serial'])->orderBy('id', 'asc')->get();
    }

    public function view_process(Request $request)
    {
        $manufacturing_order_station_id = $request->input('manufacturing_order_station_id');

        return ManufacturingOrderStation::where('id', $manufacturing_order_station_id)
        ->with(['process'])
        ->first();
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    public function scan(Request $request)
    {
        $check_license = $request->input('check_license');

        $sequence_number = $request->input('sequence_number', 1);
        $serial_number = $request->input('serial_number');

        // return [
        //     'serial_number' => $serial_number,
        //     'sequence_number' => $sequence_number
        // ];

        if ($check_license) {
            $station = ManufacturingOrderStation::where('serial_number', $serial_number)
            ->when($sequence_number, fn($q) => $q->where('manufacturing_order_segment_sequence_number', $sequence_number))
            ->with(['process', 'license', 'duration'])
            // ->orderByDesc('id')
            ->get();

            $licenses = auth()->user()?->employee?->licenses;

            if (!$station) {
                return response([
                    "errors" => [
                        "status" => [
                            "Serial not found."
                        ]
                    ],
                    "message" => "Serial not found."
                ], 422);
            }

            if (empty($station[0]['license'])) {
                // return response([
                //     "errors" => [
                //         "status" => [
                //             "License not set for this process."
                //         ]
                //     ],
                //     "message" => "License not set for this process."
                // ], 422);
                return ManufacturingOrderStation::where('serial_number', $serial_number)
                ->when($sequence_number, fn($q) => $q->where('manufacturing_order_segment_sequence_number', $sequence_number))
                ->with(['process', 'license', 'duration', 'segment'])
                // ->orderByDesc('id')
                ->get();
            }

            foreach ($licenses as $index => $license) {
                if ($station[0]['license']['id'] == $license['license_id']) {
                    $expiryDate = Carbon::parse($license['expiry_date']);

                    if ($expiryDate->isFuture()) {
                        // ✅ License is valid
                        return $station;
                    } else {
                       return response([
                            "errors" => [
                                "status" => [
                                    "License is expired"
                                ]
                            ],
                            "message" => "License is expired"
                        ], 422);
                    }
                }
            }

            // ❌ License is expired
            return response([
                "errors" => [
                    "status" => [
                        "You don’t have a license for this process."
                    ]
                ],
                "message" => "You don’t have a license for this process."
            ], 422);
        }

        return ManufacturingOrderStation::where('serial_number', $serial_number)
            ->when($sequence_number, fn($q) => $q->where('manufacturing_order_segment_sequence_number', $sequence_number))
            ->with(['process', 'license', 'duration', 'segment'])
            // ->orderByDesc('id')
            ->get();


        // return $station;
    }

    public function process(Request $request)
    {

        $status = $request->input('status', 'START_TIME');
        $is_hold = $request->input('is_hold');
        $process_id = $request->input('process_id');
        $remarks = $request->input('remarks', 'No Remarks');
        $employee_rfid = $request->input('employee_rfid');
        $type_id = $request->input('type_id', 1);

        if (!in_array($status, ['START_TIME', 'PAUSE_TIME', 'END_TIME'])) {
            return response([
                "errors" => [
                    "status" => [
                        $status . " is not found!"
                    ]
                ],
                "message" => $status . " is not found!"
            ], 422);
        }

        $process = ManufacturingOrderProcess::where('id', $process_id)
        ->with(['station'])
        // ->with(['status', 'duration'])
        // ->with(['n'])
        ->first();

        if (!$process) {
            return response([
                "errors" => [
                    "process_id" => [
                        $process_id . " is not found!"
                    ]
                ],
                "message" => $process_id . " is not found!"
            ], 422);
        }

        if ($type_id == 1) {
            if ($process->is_hold) {
                $process->update([
                    'is_hold' => 0
                ]);
            } else {
                if ($process->operator_completed) {
                    return response([
                        "errors" => [
                            "process_name" => [
                                $process->name . " is already completed!"
                            ]
                        ],
                        "message" => $process->name . " is already completed!"
                    ], 422);
                }

                $check_point = ManufacturingOrderProcess::where('manufacturing_order_station_id', $process->manufacturing_order_station_id)
                ->where('id', '<', $process_id)
                ->where('is_quality', 1)
                ->orderByDesc('id')
                ->first(); // look previous process if qc inspection

                if ($check_point) {
                    if (!$check_point->quality_validated) {
                        return response([
                            "errors" => [
                                "check_point" => [
                                    $check_point->name . " is still processing!"
                                ]
                            ],
                            "message" => "please wait for " . $check_point->name . " is still processing!",
                            "data" => $check_point
                        ], 422);
                    } else {

                        $check_operator = ManufacturingOrderProcess::where('manufacturing_order_station_id', $process->manufacturing_order_station_id)
                        ->where('id', '<', $process_id)
                        ->where('is_quality', '!=', 1)
                        ->orderByDesc('id')
                        ->first(); // look previous process if qc inspection

                        if ($check_operator) {
                            if (!$check_operator->operator_completed) {
                                return response([
                                    "errors" => [
                                        "process_name" => [
                                            $check_operator->name . " is not completed!"
                                        ]
                                    ],
                                    "message" => $check_operator->name . " is not completed!"
                                ], 422);
                            }
                        }
                    }
                } else {
                    $check_operator = ManufacturingOrderProcess::where('manufacturing_order_station_id', $process->manufacturing_order_station_id)
                    ->where('id', '<', $process_id)
                    ->orderByDesc('id')
                    ->first(); // look previous process if qc inspection

                    if ($check_operator) {
                        if (!$check_operator->operator_completed) {
                            return response([
                                "errors" => [
                                    "process_name" => [
                                        $check_operator->name . " is not completed!"
                                    ]
                                ],
                                "message" => $check_operator->name . " is not completed!"
                            ], 422);
                        }
                    }
                }
            }
        }

        if ($type_id == 2) {

            if ($is_hold) {
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 6,
                    'start_time' => now(),
                    'end_time' => now(),
                    'manufacturing_order_process_type_id' => 2
                ]);
                $process->update([
                    'is_hold' => 1,
                    'manufacturing_order_process_status_id' => 6
                ]);

                return ManufacturingOrderProcess::where('id', $process_id)
                ->with(['status', 'duration'])
                ->first();
            }

            if (!$process->is_quality) {
                $checkIfExist = ManufacturingOrderProcessDuration::where('manufacturing_order_process_id', $process_id)
                    ->where('manufacturing_order_process_type_id', 1)
                    ->orderByDesc('id')
                    ->first();

                if (!$checkIfExist) {
                    return response([
                        "errors" => [
                            "process_name" => [
                                $process->name . " is not start by operator!"
                            ]
                        ],
                        "message" => $process->name . " is not start by operator!"
                    ], 422);
                }
            }
        }

        $station = $process->station;

        $latest = ManufacturingOrderProcessDuration::where('manufacturing_order_process_id', $process_id)
        ->where('manufacturing_order_process_type_id', $type_id)
        ->orderByDesc('id')
        ->first();

        $userId = auth()->id();

        if ($status == 'START_TIME') {
            if (!$latest) {
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 2,
                    'start_time' => now(),
                    'manufacturing_order_process_type_id' => $type_id,
                    'manage_user_start' => $userId
                ]);
            } elseif ($latest->end_time) {
                if ($type_id == 1) {
                    $process->update([
                        'manufacturing_order_process_status_id' => 2,
                        'operator_completed' => false
                    ]);
                }
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 2,
                    'start_time' => now(),
                    'manufacturing_order_process_type_id' => $type_id,
                    'manage_user_start' => $userId
                ]);
            }

            if ($type_id == 1) {
                $process->update([
                    'manufacturing_order_process_status_id' => 2,
                    'operator_completed' => 0
                ]);
            }

            if ($type_id == 2) {
                $process->update([
                    'manufacturing_order_process_status_id' => 2,
                    'quality_validated' => 0
                ]);
            }

            if ($station->manufacturing_order_station_status_id == 1) {
                ManufacturingOrderStation::where('id', $station->id)
                    ->update([
                        'manufacturing_order_station_status_id' => 2
                    ]);
            }
        }

        if ($status == 'PAUSE_TIME') {

            $process->update([
                'manufacturing_order_process_status_id' => 4
            ]);
            ManufacturingOrderProcessDuration::where('id', $latest->id)
            ->update([
                'manufacturing_order_process_status_id' => 4,
                'end_time' => now(),
                'remarks' => $remarks,
                'manage_user_stop' => $userId
            ]);
        }

        if ($status == 'END_TIME') {
            // return $latest->manufacturing_order_process_status_id;
            if ($latest->manufacturing_order_process_status_id == 4) {
                return response([
                    "errors" => [
                        "process_name" => [
                            'You cannot stop this process: [' . $process->name . "], please refresh or scan again!"
                        ]
                    ],
                    "message" => 'You cannot stop this process: [' . $process->name . "], please refresh or scan again!"
                ], 422);
            }

            if ($process->manufacturing_order_process_status_id == 4) {
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 3,
                    'start_time' => now(),
                    'end_time' => now(),
                    'manage_user_start' => $userId,
                    'manage_user_stop' => $userId
                ]);
            } else {
                ManufacturingOrderProcessDuration::where('id', $latest->id)
                ->update([
                    'manufacturing_order_process_status_id' => 3,
                    'manage_user_stop' => $employee_rfid,
                    'end_time' => now(),
                    'manage_user_stop' => $userId
                ]);
            }


            if ($type_id == 1) {
                $process->update([
                    'manufacturing_order_process_status_id' => 3,
                    'operator_completed' => 1
                ]);
            }

            if ($type_id == 2) {
                $process->update([
                    'manufacturing_order_process_status_id' => 3,
                    'quality_validated' => 1
                ]);
            }

            $process = ManufacturingOrderProcess::where('id', $process_id)
                ->with(['station'])
                ->first();

            $station = $process->station;

            if ($station->process_list_count == 0) {
                ManufacturingOrderStation::where('id', $station->id)
                ->update([
                    'manufacturing_order_station_status_id' => 3
                ]);
            }
        }

        return ManufacturingOrderProcess::where('id', $process_id)
        ->with(['status', 'duration'])
        ->first();
    }

    public function process_backup(Request $request)
    {
        $status = $request->input('status', 'START_TIME');
        $process_id = $request->input('process_id');
        $remarks = $request->input('remarks', 'No Remarks');
        $employee_rfid = $request->input('employee_rfid');

        if (!in_array($status, ['START_TIME', 'PAUSE_TIME', 'END_TIME'])) {
            return response([
                "errors" => [
                    "status" => [
                        $status . " is not found!"
                    ]
                ],
                "message" => $status . " is not found!"
            ], 422);
        }

        $process = ManufacturingOrderProcess::where('id', $process_id)
        ->with(['station'])
        // ->with(['status', 'duration'])
        // ->with(['n'])
        ->first();



        $station = $process->station;

        if (!$process) {
            return response([
                "errors" => [
                    "process_id" => [
                        $process_id . " is not found!"
                    ]
                ],
                "message" => $process_id . " is not found!"
            ], 422);
        }

        if ($process->manufacturing_order_process_status_id == 3) {
            return response([
                "errors" => [
                    "process_name" => [
                        $process->name . " is already completed!"
                    ]
                ],
                "message" => $process->name . " is already completed!"
            ], 422);
        }

        $latest = ManufacturingOrderProcessDuration::where('manufacturing_order_process_id', $process_id)
        ->orderByDesc('id')
        ->first();

        if ($status == 'START_TIME') {
            if (!$latest) {
                $process->update([
                    'manufacturing_order_process_status_id' => 2
                ]);
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 2,
                    'start_time' => now()
                ]);
            } elseif ($latest->end_time) {
                $process->update([
                    'manufacturing_order_process_status_id' => 2
                ]);
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 2,
                    'start_time' => now()
                ]);
            }

            if ($station->manufacturing_order_station_status_id == 1) {
                ManufacturingOrderStation::where('id', $station->id)
                    ->update([
                        'manufacturing_order_station_status_id' => 2
                    ]);
            }
        }

        if ($status == 'PAUSE_TIME') {

            $process->update([
                'manufacturing_order_process_status_id' => 4
            ]);
            ManufacturingOrderProcessDuration::where('id', $latest->id)
            ->update([
                'manufacturing_order_process_status_id' => 4,
                'end_time' => now(),
                'remarks' => $remarks
            ]);
        }

        if ($status == 'END_TIME') {

            if ($process->manufacturing_order_process_status_id == 4) {
                $process->update([
                    'manufacturing_order_process_status_id' => 3
                ]);
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 3,
                    'start_time' => now(),
                    'end_time' => now()
                ]);
            } else {
                $process->update([
                    'manufacturing_order_process_status_id' => 3
                ]);
                ManufacturingOrderProcessDuration::where('id', $latest->id)
                ->update([
                    'manufacturing_order_process_status_id' => 3,
                    'manage_user_stop' => $employee_rfid,
                    'end_time' => now()
                ]);
            }

            $process = ManufacturingOrderProcess::where('id', $process_id)
                ->with(['station'])
                ->first();

            $station = $process->station;

            if ($station->process_list_count == 0) {
                ManufacturingOrderStation::where('id', $station->id)
                ->update([
                    'manufacturing_order_station_status_id' => 3
                ]);
            }
        }

        return ManufacturingOrderProcess::where('id', $process_id)
        ->with(['status', 'duration'])
        ->first();
    }

    public function view_sub_process(Request $request)
    {

        $process_id = $request->input('process_id');

        return ManufacturingOrderProcess::where('id', $process_id)
        ->with(['status', 'sub_process', 'duration'])
        ->first();
    }

    public function view_check_list(Request $request)
    {

        $check_list_id = $request->input('check_list_id');

        return ManufacturingOrderProcessCheckList::where('id', $check_list_id)
        ->with(['status', 'logs'])
        ->first();
    }

    // public function view_check_list(Request $request)
    // {

    //     $process_id = $request->input('process_id');

    //     return ManufacturingOrderProcess::where('id', $process_id)
    //     ->with(['status', 'check_list', 'duration'])
    //     ->first();
    // }

    public function material_assign_serial(Request $request)
    {

        $mo_id = $request->input('mo_id');
        $material_id = $request->input('material_id');
        $serial = $request->input('serial'); // kit serial or sub assembly serial

        $sub_process = ManufacturingOrderSubProcess::where('id', $material_id)
        ->with(['serial', 'internal_part_number'])
        ->first();

        if (!$sub_process) {
            return response([
                "errors" => [
                    "material_id" => [
                        $sub_process->name . " is not found!"
                    ]
                ],
                "message" => $sub_process->name . " is not found!"
            ], 422);
        }

        if (!$sub_process) {
            return response([
                "errors" => [
                    "material_id" => [
                        $sub_process->name . " is not found!"
                    ]
                ],
                "message" => $sub_process->name . " is not found!"
            ], 422);
        }

        if ($sub_process->is_kit_list) {
            $kit_serial_result = KitItemSerialNumber::where('kit_list_part_serial_number', $serial)
            ->whereIn('kit_list_item_serial_number_status_id', [1, 2])
            ->whereHas('kit_list_item', function ($query) use ($sub_process, $mo_id) {
                $ipn_number = $sub_process->internal_part_number->pluck('ipn_number')->toArray();
                // $ipn_number = preg_replace('/\s+/', '', $ipn_number);
                // $ipn_number = explode("/", $ipn_number);

                $query->whereIn('ipn', $ipn_number);
                // $query->where('mo_id', $mo_id);
                // $query->when($mo_id, fn($q) => $q->where('mo_id', $mo_id));
            })
            ->with(['kit_list_item'])
            ->first();

            if (!$kit_serial_result) {
                return response([
                    "errors" => [
                        "serial" => [
                            $serial . " is not found!"
                        ]
                    ],
                    "message" => $serial . " is not found!"
                    // "sub_process" => $sub_process
                ], 422);
            }

            if ($kit_serial_result->kit_list_item_serial_number_status_id === 2) {
                // $serial = ManufacturingOrderSerial::where('serial_number', $serial)
                // ->with(['process'])
                // ->first();

                return response([
                    "errors" => [
                        "kit_serial" => [
                            "kit_serial already used!"
                        ]
                    ],
                    "message" => $serial . ' is already used !',
                    "data" => $sub_process
                ], 422);
            }

            if ($kit_serial_result->kit_list_item_serial_number_status_id === 1) {

                // $sub_process->update(
                //     "is_used" => 1
                // );

                $internal_part_number = ManufacturingOrderSubProcessInternalPartNumber::where('manufacturing_order_sub_process_id', $material_id)
                ->where('ipn_number', $kit_serial_result->kit_list_item->ipn);
                $internal_part_number->update([
                    "is_used" => 1
                ]);

                $update_quantity = DB::table('manufacturing_order_sub_processes')
                ->where('id', $sub_process->id)
                ->where('serial_count', '>', 0)
                ->update([
                    'serial_count' => DB::raw('serial_count - 1')
                ]);

                if (!$update_quantity) {
                    return response([
                        "errors" => [
                            "serial_quantity" => [
                                'This ' . $kit_serial_result->kit_list_item->ipn . ' is already assigned!'
                            ]
                        ],
                        "message" => 'This ' . $kit_serial_result->kit_list_item->ipn . ' is already assigned!',
                        "data" => []
                    ], 422);
                }

                $received_items = DB::table('kit_list_received_items')
                ->where('kit_list_item_id', $kit_serial_result->kit_list_item_id)
                ->whereColumn('used_quantity', '<', 'received_quantity') // compare two columns
                ->update([
                    'used_quantity' => DB::raw('used_quantity + 1')
                ]);

                if ($received_items) {
                    $kit_serial_result->update([
                        'kit_list_item_serial_number_status_id' => 2,
                    ]);

                    ManufacturingOrderSerial::create([
                        'manufacturing_order_sub_process_id' => $material_id,
                        'serial_number' => $serial,
                        'ipn' => $kit_serial_result->kit_list_item->ipn,
                        'name' => $kit_serial_result->kit_list_item->description
                    ]);
                } else {
                    return response([
                        "errors" => [
                            "serial_quantity" => [
                                "all serial_quantity already scanned!"
                            ]
                        ],
                        "message" => 'All Serial Quantity already scanned!',
                        "data" => []
                    ], 422);
                }
            } else {
                $serial_result = ManufacturingOrderStation::where('serial_number', $serial)
                    // ->where('mo_id', $station->mo_id)
                    ->when($mo_id, fn($q) => $q->where('mo_id', $mo_id))
                    ->first();
            }
        }

        return ManufacturingOrderSubProcess::where('id', $material_id)
        ->with(['serial', 'internal_part_number'])
        ->first();
    }

    public function material_assign_torque(Request $request)
    {
        $material_id = $request->input('material_id');
        $name = $request->input('name'); // kit serial or sub assembly serial

        $torque_item = TorqueRecordItem::whereHas('torque_record', function ($query) use ($name) {
                $query->whereDate('created_at', now());
                // ->where('torque_name', $name);
                $query->where('torque_name', $name);
            })
            ->with(['torque_record'])
            ->get()->last();

        if (!$torque_item) {
            return response([
                "errors" => [
                    "serial" => [
                        "Torque record is not found!"
                    ]
                ],
                "message" => "Torque record is not found!"
            ], 422);
        }
        $value = json_decode($torque_item->value);
        // $sub_process = ManufacturingOrderSubProcess::find($material_id);
        // $sub_process->update([
        //     'machine_tool_torque_range' => $torque_item->min . '-' . $torque_item->max . 'Nm',
        //     'machine_tool_torque_name' => $torque_item->torque_record->torque_name,
        //     'machine_tool_torque_value' => end($value)
        // ]);

        $torque = ManufacturingOrderSubProcessTorque::where('manufacturing_order_sub_process_id', $material_id)
        ->where('torque_name', $name)
        ->first();

        if (!$torque) {
            return response([
                "errors" => [
                    "torque" => [
                        "Torque record is not match in this material!"
                    ]
                ],
                "message" => "Torque record is not match in this material!"
            ], 422);

        }

        $torque->update([
            'value' => end($value)
        ]);

        return ManufacturingOrderSubProcess::with(['serial', 'torque'])->find($material_id);
    }

    public function material_assign_chemical(Request $request)
    {
        $material_id = $request->input('material_id');
        $chemical_name = $request->input('chemical_name');
        $chemical_expiration = $request->input('chemical_expiration');

        $sub_process = ManufacturingOrderSubProcess::find($material_id);
        $sub_process->update([
            'chemical_name' => $chemical_name,
            'chemical_expiration' => $chemical_expiration
        ]);

        return ManufacturingOrderSubProcess::with(['serial'])->find($material_id);
    }



    public function check_list(Request $request)
    {
        $id = $request->input('id');
        $remarks = $request->input('remarks');
        $status_id = $request->input('status_id', 1);
        $userId = auth()->id();

        $check_list = ManufacturingOrderProcessCheckList::find($id);
        $check_list->update([
            'remarks' => $remarks,
            'manufacturing_order_process_check_list_status_id' => $status_id
        ]);

        $logs = ManufacturingOrderProcessCheckListLog::create([
            'manufacturing_order_process_check_list_id' => $id,
            'manufacturing_order_process_check_list_status_id' => $status_id,
            'remarks' => $remarks,
            'job' => '[]',
            'manage_user' => $userId
        ]);

        if ($request->hasFile('files')) {

            // If you want to REMOVE old images first
            // $result->clearMediaCollection('product');

            foreach ($request->file('files') as $file) {
                $extension = $file->getClientOriginalExtension(); // jpg, jpeg, png, etc.

                $logs->addMedia($file)
                ->usingFileName(
                    'SIGN_' . $id . '_' . now()->format('YmdHis') . '.' . $extension
                )
                ->toMediaCollection('check-list-log');
            }
        }

        return ManufacturingOrderProcessCheckList::with(['status', 'logs'])
        ->find($id);
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderProcess $manufacturingOrderProcess)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderProcess $manufacturingOrderProcess)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManufacturingOrderProcess $manufacturingOrderProcess)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderProcess $manufacturingOrderProcess)
    {
        //
    }



    public function view_material(Request $request)
    {
        $process_id = $request->input('process_id');

        return ManufacturingOrderSubProcess::where('manufacturing_order_process_id', $process_id)
        ->with(['serial', 'torque', 'internal_part_number'])
        ->get();
    }

    public function view_kit_serial(Request $request)
    {
        $ipn_number = $request->input('ipn_number');
        $mo_id = $request->input('mo_id');

        return KitItemSerialNumber::whereHas('kit_list_item', function ($query) use ($ipn_number, $mo_id) {
            $query->where('ipn', $ipn_number);
            $query->where('mo_id', $mo_id);
        })
        ->with(['kit_list_item', 'status'])
        ->get();
    }

    public function view_torque(Request $request)
    {

        $torque_name = $request->input('torque_name');
        $filter_date = $request->input('filter_date', now());

        return TorqueRecord::whereIN('torque_name', $torque_name)
        ->whereDate('created_at', $filter_date)
        ->with(['items', 'torque_tool'])
        ->get();
    }
}
