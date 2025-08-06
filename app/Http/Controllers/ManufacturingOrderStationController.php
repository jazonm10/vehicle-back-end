<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderSegment;
use App\Models\ManufacturingOrderStation;
use App\Models\ManufacturingOrderStationDuration;
use App\Models\ManufacturingOrderSerial;
use App\Models\KitItemSerialNumber;
use App\Models\ManufacturingOrderProcess;
use Illuminate\Http\Request;

use Carbon\Carbon;

use Illuminate\Support\Facades\DB;
class ManufacturingOrderStationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $manufacturing_order_segment_id = $request->input('manufacturing_order_segment_id');

        $respond = ManufacturingOrderStation::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($manufacturing_order_segment_id) {
            $respond->where('manufacturing_order_segment_id', $manufacturing_order_segment_id);
        }

        return $respond->with(['duration', 'process', 'status'])->orderBy('id', 'asc')->get();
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

    /**
     * @OA\Post(
     *     path="/api/scan-serial",
     *     summary="Start time and return details",
     *     description="",
     *     tags={"Manufacture Order Segment Station"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"serial_number"},
     *             @OA\Property(property="serial_number", type="string", example="300KWG25E0006")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function scan(Request $request)
    {

        $serial_number = $request->input('serial_number');
        $status_id = $request->input('status_id');
        $manage_user = $request->input('manage_user');

        // pre-assy
        $station = $request->input('station');
        $station_id = $request->input('station_id');
        $sequence_number = $request->input('sequence_number');
        $manufacturing_order_segment_sequence_number = $request->input('manufacturing_order_segment_sequence_number');


        $now = Carbon::now();

        if ($manufacturing_order_segment_sequence_number) {
            return $this->pre_assy($request);
        }

        $exist = ManufacturingOrderStation::where('serial_number', $serial_number)
        ->when($station_id, fn($q) => $q->where('id', $station_id))
        ->orderByDesc('id')
        ->first();

        if (!$exist) {
            return response([
                "errors" => [
                    "station_serial_number" => [
                        "station_serial_number not found!"
                    ]
                ],
                "message" => 'Serial number not found in station!'
            ], 422);
        }



        if ($station_id) {

            // return $exist->sequence_number;
            $pendingPrevious = ManufacturingOrderStation::where('serial_number', $serial_number)
            ->where('manufacturing_order_segment_id', $exist->manufacturing_order_segment_id)
            ->where('sequence_number', '<', $exist->sequence_number)
            ->where('manufacturing_order_station_status_id', '!=', 3)
            ->with(['process', 'duration'])
            ->orderBy('id', 'desc')
            ->first();

            if ($pendingPrevious) {
                return response([
                    "errors" => [
                        "station_serial_number" => [
                            "station_serial_number not found!"
                        ]
                    ],
                    "message" => "Cannot proceed: previous child ID {$pendingPrevious->serial_number} is still pending.",
                    "data" => $pendingPrevious
                ], 422);
            }
            // return $pendingPrevious;
        }

        // return "stop";

        if ($exist->manufacturing_order_station_status_id == 3) {
            return ManufacturingOrderStation::where('serial_number', $serial_number)
            ->when($station_id, fn($q) => $q->where('id', $station_id))
            ->with(['process', 'duration'])
            ->get();
        }

       $latest = ManufacturingOrderStationDuration::where('serial_number', $serial_number)
        ->when($station_id, fn($q) => $q->where('manufacturing_order_station_id', $station_id))
        ->orderByDesc('id')
        ->first();


        if (!$latest) {
            // No record exists: insert start_time
            ManufacturingOrderStationDuration::create([
                'manufacturing_order_station_id' => $exist->id,
                'manufacturing_order_station_status_id' => 1,
                'serial_number' => $serial_number,
                'start_time' => $now,
                'manage_user_start' => $manage_user
            ]);

            $station_status = ManufacturingOrderStation::find($exist->id);
            $station_status->update([
                'manufacturing_order_station_status_id' => 4
            ]);

            return ManufacturingOrderStation::where('serial_number', $serial_number)
            ->when($station_id, fn($q) => $q->where('id', $station_id))
            ->with(['process', 'duration'])
            ->get();
        } elseif ($latest && !$latest->end_time) {

            // Record exists with start_time only: update end_time
            if ($status_id) {
                $employee_rfid = $request->input('employee_rfid');
                if ($status_id === 3) {
                    if (!$employee_rfid) {
                        return response([
                            "errors" => [
                                "employee_rfid" => [
                                    "employee_rfid is required!"
                                ]
                            ],
                            "message" => 'Employee rfid is required!'
                        ], 422);
                    }
                }
                $remarks = $request->input('remarks'); // if abi
                if ($status_id === 2) {
                    if (!$remarks) {
                        return response([
                            "errors" => [
                                "remarks" => [
                                    "remarks is required!"
                                ]
                            ],
                            "message" => 'Remarks is required!'
                        ], 422);
                    }
                }
                DB::table('manufacturing_order_station_durations')
                    ->where('id', $latest->id)
                    ->update([
                        'manufacturing_order_station_status_id' => $status_id,
                        'end_time' => $now,
                        'remarks' => $remarks,
                        'manage_user_stop' => $employee_rfid
                    ]);

                // update closed or abi
                $update_status = ManufacturingOrderStation::find($exist->id);
                $update_status->update([
                    'manufacturing_order_station_status_id' => $status_id
                ]);

                $this->updateSegmentifDone($request, 1);

                // if ($status_id === 3) {
                //     ManufacturingOrderStation::where('serial_number', $serial_number)
                //     ->when($station_id, fn($q) => $q->where('id', $station_id))
                //     ->update([
                //         'manufacturing_order_station_status_id' => 3
                //     ]);

                //     $this->updateSegmentifDone($request);
                // }
            }

            $process_id = $request->input('process_id');
            $is_kit_list = $request->input('is_kit_list'); // check in kit list = 1, else = 0 sub-assy serial

            if ($process_id) {

                $kit_serial = $request->input('kit_serial');

                if ($kit_serial) {

                    $process = ManufacturingOrderProcess::find($process_id);
                    // return [
                    //     $process, $exist
                    // ];

                    if ($process->is_kit_list) {


                        $kit_serial_result = KitItemSerialNumber::where('kit_list_part_serial_number', $kit_serial)
                        ->whereIn('kit_list_item_serial_number_status_id', [1, 2])
                        ->whereHas('kit_list_item', function ($query) use ($process, $exist) {
                            $ipn_number = $process->ipn_number;
                            $ipn_number = preg_replace('/\s+/', '', $ipn_number);
                            $ipn_number = explode("/", $ipn_number);

                            $query->whereIn('ipn', $ipn_number);
                            $query->where('mo_id', $exist->mo_id);
                        })
                        ->with(['kit_list_item'])
                        ->first();

                        if (!$kit_serial_result) {
                            return response([
                                "errors" => [
                                    "kit_serial" => [
                                        "kit_serial not found!"
                                    ]
                                ],
                                "message" => 'Check kit_serial not found in , please check kit list!',
                                "data" => []
                            ], 422);
                        }

                        if ($kit_serial_result->kit_list_item_serial_number_status_id === 1) {

                            $update_quantity = DB::table('manufacturing_order_processes')
                            ->where('id', $process_id)
                            ->where('serial_count', '>', 0)
                            ->update([
                                'serial_count' => DB::raw('serial_count - 1')
                            ]);

                            $process->update([
                                'manufacturing_order_process_status_id' => 2
                            ]);

                            if ($update_quantity) {
                                $kit_serial_result->update([
                                    'kit_list_item_serial_number_status_id' => 2,
                                ]);

                                ManufacturingOrderSerial::create([
                                    'manufacturing_order_process_id' => $process_id,
                                    'serial_number' => $kit_serial,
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

                            return ManufacturingOrderStation::where('serial_number', $serial_number)
                            ->with(['process', 'duration'])
                            ->get();
                        }
                        if ($kit_serial_result->kit_list_item_serial_number_status_id === 2) {
                            $serial = ManufacturingOrderSerial::where('serial_number', $kit_serial)
                            ->with(['process'])
                            ->first();

                            return response([
                                "errors" => [
                                    "kit_serial" => [
                                        "kit_serial already used!"
                                    ]
                                ],
                                "message" => 'Already used in '. $serial->process->station->mo_id,
                                "data" => $serial
                            ], 422);
                        }
                    } else {
                        $serial_result = ManufacturingOrderStation::where('serial_number', $kit_serial)
                        ->where('mo_id', $exist->mo_id)
                        // ->where('manufacturing_order_station_status_id', 3)
                        ->first();

                        if (!$serial_result) {
                            return response([
                                "errors" => [
                                    "station_serial_number" => [
                                        "station_serial_number not found!"
                                    ]
                                ],
                                "message" => 'Serial number not found in station!',
                                "data" => []
                            ], 422);
                        }

                        if ($process->ipn_number != $serial_result->product_ref_code) {
                            return response([
                                "errors" => [
                                    "station_serial_number" => [
                                        "station_serial_number not match in process ipn!"
                                    ]
                                ],
                                "message" => 'Station serial number not match in process!',
                                "data" => []
                            ], 422);
                        }

                        // return $serial_result->manufacturing_order_station_status_id;

                        if ($serial_result) {
                            // return $serial_result->manufacturing_order_station_status_id;
                            if ($serial_result->manufacturing_order_station_status_id === 3) {
                                // return "hello";
                                if ($serial_result->assign_process_id) {
                                    $assign_process_result = ManufacturingOrderStation::whereHas('process', function ($query) use ($serial_result) {
                                        $query->where('id', $serial_result->assign_process_id);
                                    })
                                    ->first();
                                    return response([
                                        "errors" => [
                                            "station_serial_number" => [
                                                "station_serial_number is already assigned!"
                                            ]
                                        ],
                                        "message" => $kit_serial . ' (' . $serial_result->name . ')' . ' is already assigned!',
                                        "station_name" => $serial_result->name,
                                        "top_level_serial_number_default_assignment" => $serial_result->top_level_serial_number,
                                        "top_level_serial_number_current_assignment" => $assign_process_result->top_level_serial_number,
                                        "mo_id" => $assign_process_result->mo_id,
                                        "data" => $assign_process_result
                                    ], 422);
                                }

                                $update_quantity = DB::table('manufacturing_order_processes')
                                ->where('id', $process_id)
                                ->where('serial_count', '>', 0)
                                ->update([
                                    'serial_count' => DB::raw('serial_count - 1')
                                ]);

                                $manufacture_order_serial = ManufacturingOrderSerial::create([
                                    'manufacturing_order_process_id' => $process_id,
                                    'serial_number' => $kit_serial,
                                    'name' => $serial_result->name
                                ]);

                                $serial_result->update([
                                    'assign_process_id' => $process_id
                                ]);
                                return ManufacturingOrderStation::where('serial_number', $serial_number)
                                ->when($station_id, fn($q) => $q->where('id', $station_id))
                                ->with(['process', 'duration'])
                                ->get();
                                return "available";
                            }
                            return response([
                                "errors" => [
                                    "station_serial_number" => [
                                        "station_serial_number not done!"
                                    ]
                                ],
                                "message" => $kit_serial. ' is still processing!',
                                "data" => $serial_result
                            ], 422);
                        }
                    }

                }
            }

            // KitItemSerialNumber

            return ManufacturingOrderStation::where('serial_number', $serial_number)
            ->when($station_id, fn($q) => $q->where('id', $station_id))
            ->with(['process', 'duration'])
            ->get();
        } else {
            // Record exists with both start and end time: insert new start_time
            // back to status 1 = open
            if ($exist->manufacturing_order_station_status_id == 2) {
                ManufacturingOrderStation::find($exist->id)->update([
                    'manufacturing_order_station_status_id' => 4
                ]);

                ManufacturingOrderStationDuration::create([
                    'manufacturing_order_station_id' => $exist->id,
                    'manufacturing_order_station_status_id' => 4,
                    'serial_number' => $serial_number,
                    'start_time' => $now,
                    'manage_user_start' => $manage_user
                ]);

                return ManufacturingOrderStation::where('serial_number', $serial_number)
                ->with(['process', 'duration'])
                ->get();

            }

        }
    }

    public function pre_assy($request)
    {
        $serial_number = $request->input('serial_number');
        $manufacturing_order_segment_sequence_number = $request->input('manufacturing_order_segment_sequence_number');
        $sequence_number = $request->input('sequence_number');
        $status_id = $request->input('status_id');
        $manage_user = $request->input('manage_user');
        $process_id = $request->input('process_id');
        $now = Carbon::now();

        // check station in sub assy ex. holster
        if ($manufacturing_order_segment_sequence_number && $sequence_number) {

            $exist = ManufacturingOrderStation::where('serial_number', $serial_number)
                ->with(['process', 'duration'])
                ->first();

            if (!$exist) {
                    return response([
                        "errors" => [
                            "station_serial_number" => [
                                $serial_number . " is not found!"
                            ]
                        ],
                        "message" => $serial_number . " is not found!"
                    ], 422);
                }


            $result = ManufacturingOrderStation::where('mo_id', $exist->mo_id)
                    ->where('manufacturing_order_segment_sequence_number', $manufacturing_order_segment_sequence_number)
                    ->where('sequence_number', $sequence_number)
                    ->with(['process', 'duration'])
                    ->first();


            $station_data = [];

            foreach ($result->process as $key => $value) {
                if ($value->is_kit_list == 0) {
                    if ($value->ipn_number) {
                        $station_data[] = ManufacturingOrderStation::where('mo_id', $exist->mo_id)
                        ->where('product_ref_code', $value->ipn_number)
                        ->get();
                    }
                }
            }

            return $station_data;
        }



        if ($manufacturing_order_segment_sequence_number) {


            $exist = ManufacturingOrderStation::where('serial_number', $serial_number)
                ->first();


            $pendingCount = ManufacturingOrderSegment::where('sequence_number', '<', $manufacturing_order_segment_sequence_number)
                ->where('sequence_number', '>', 1)
                ->where('manufacturing_order_segment_status_id', '!=', 2)
                ->where('manufacturing_order_id', $exist->manufacturing_order_id)
                ->with(['status', 'station'])
                ->first();


            // return [
            //     "pending" => $pendingCount,
            //     "serial_number" => $serial_number,
            //     "manufacturing_order_segment_sequence_number" => $manufacturing_order_segment_sequence_number
            // ];

            if ($pendingCount) {
                return response([
                    "errors" => [
                        "station_serial_number" => [
                            $pendingCount->name . " still processing!"
                        ]
                    ],
                    "message" => $pendingCount->name . " still processing!",
                    "station_name" => $pendingCount->name,
                    "top_level_serial_number" => $exist->top_level_serial_number,
                    "mo_id" => $exist->mo_id,
                    "data" => $pendingCount
                ], 422);
            }

            // return "hello";

            if (!$exist) {
                return response([
                    "errors" => [
                        "station_serial_number" => [
                            $serial_number . ' not found!'
                        ]
                    ],
                    "message" => $serial_number . ' not found!'
                ], 422);
            }

            $station = ManufacturingOrderStation::where('serial_number', $serial_number)
                ->where('manufacturing_order_segment_sequence_number', $manufacturing_order_segment_sequence_number)
                ->whereIn('manufacturing_order_station_status_id', [1, 2, 4])
                ->first();


            if (!$station) {
                return response([
                    "errors" => [
                        "station_serial_number" => [
                            $serial_number . " is already done!"
                        ]
                    ],
                    "message" => $serial_number . " is already done!"
                ], 422);
            }

            // if ($station->manufacturing_order_station_status_id == 3) {
            //     return ManufacturingOrderStation::where('id', $station->id)
            //         ->with(['process', 'duration'])
            //         ->get();
            // }

            $latest = ManufacturingOrderStationDuration::where('serial_number', $serial_number)
                ->where('manufacturing_order_station_id', $station->id)
                ->orderByDesc('id')
                ->first();

            if (!$latest) {
                ManufacturingOrderStationDuration::create([
                    'manufacturing_order_station_id' => $station->id,
                    'manufacturing_order_station_status_id' => 1,
                    'serial_number' => $serial_number,
                    'start_time' => $now,
                    'manage_user_start' => $manage_user
                ]);

                $station_status = ManufacturingOrderStation::find($station->id);
                $station_status->update([
                    'manufacturing_order_station_status_id' => 4
                ]);

                // return ManufacturingOrderStation::where('id', $station->id)
                //     ->with(['process', 'duration'])
                //     ->get();
            } elseif ($latest && !$latest->end_time) {
                // return ManufacturingOrderStation::where('id', $station->id)
                // ->with(['process', 'duration'])
                // ->get();
                if ($status_id) {
                    return $this->status($request, $station, $latest, $manufacturing_order_segment_sequence_number);
                }
                if ($process_id) {
                    return $this->process($request, $station);
                }
                // return ManufacturingOrderStation::where('id', $station->id)
                //     ->with(['process', 'duration'])
                //     ->get();
            } else {
            // Record exists with both start and end time: insert new start_time
            // back to status 1 = open
                if ($station->manufacturing_order_station_status_id == 2) {
                    ManufacturingOrderStation::find($station->id)->update([
                        'manufacturing_order_station_status_id' => 4
                    ]);

                    ManufacturingOrderStationDuration::create([
                        'manufacturing_order_station_id' => $station->id,
                        'manufacturing_order_station_status_id' => 4,
                        'serial_number' => $serial_number,
                        'start_time' => $now,
                        'manage_user_start' => $manage_user
                    ]);

                    return ManufacturingOrderStation::where('id', $station->id)
                            ->with(['process', 'duration'])
                            ->get();

                }

            }
            return ManufacturingOrderStation::where('id', $station->id)
                ->with(['process', 'duration'])
                ->get();

        }

    }

    public function status($request, $station, $latest, $manufacturing_order_segment_sequence_number)
    {
        $status_id = $request->input('status_id');
        $employee_rfid = $request->input('employee_rfid');
        $now = Carbon::now();
        if ($status_id === 3) {
            if (!$employee_rfid) {
                return response([
                    "errors" => [
                        "employee_rfid" => [
                            "employee_rfid is required!"
                        ]
                    ],
                    "message" => 'Employee rfid is required!'
                ], 422);
            }
        }
        $remarks = $request->input('remarks'); // if abi
        if ($status_id === 2) {
            if (!$remarks) {
                return response([
                    "errors" => [
                        "remarks" => [
                            "remarks is required!"
                        ]
                    ],
                    "message" => 'Remarks is required!'
                ], 422);
            }
        }
        DB::table('manufacturing_order_station_durations')
            ->where('id', $latest->id)
            ->update([
                'manufacturing_order_station_status_id' => $status_id,
                'end_time' => $now,
                'remarks' => $remarks,
                'manage_user_stop' => $employee_rfid
            ]);

        // update closed or abi
        $update_status = ManufacturingOrderStation::find($station->id);
        $update_status->update([
            'manufacturing_order_station_status_id' => $status_id
        ]);

        $this->updateSegmentifDone($request, $manufacturing_order_segment_sequence_number);
        return ManufacturingOrderStation::where('id', $station->id)
                ->with(['process', 'duration'])
                ->get();
    }

    public function process($request, $station)
    {

        $process_id = $request->input('process_id');
        $kit_serial = $request->input('kit_serial');

        if ($process_id) {

            if ($kit_serial) {

                $process = ManufacturingOrderProcess::find($process_id);

                if ($process->is_kit_list) {

                    $kit_serial_result = KitItemSerialNumber::where('kit_list_part_serial_number', $kit_serial)
                    ->whereIn('kit_list_item_serial_number_status_id', [1, 2])
                    ->whereHas('kit_list_item', function ($query) use ($process, $station) {
                        $ipn_number = $process->ipn_number;
                        $ipn_number = preg_replace('/\s+/', '', $ipn_number);
                        $ipn_number = explode("/", $ipn_number);

                        $query->whereIn('ipn', $ipn_number);
                        $query->where('mo_id', $exist->mo_id);
                    })
                    ->with(['kit_list_item'])
                    ->first();

                    if (!$kit_serial_result) {
                        return response([
                            "errors" => [
                                "kit_serial" => [
                                    "kit_serial not found!"
                                ]
                            ],
                            "message" => 'Check kit_serial not found in , please check kit list!',
                            "data" => []
                        ], 422);
                    }

                    if ($kit_serial_result->kit_list_item_serial_number_status_id === 1) {

                        $update_quantity = DB::table('manufacturing_order_processes')
                        ->where('id', $process_id)
                        ->where('serial_count', '>', 0)
                        ->update([
                            'serial_count' => DB::raw('serial_count - 1')
                        ]);

                        $process->update([
                            'manufacturing_order_process_status_id' => 2
                        ]);

                        if ($update_quantity) {
                            $kit_serial_result->update([
                                'kit_list_item_serial_number_status_id' => 2,
                            ]);

                            ManufacturingOrderSerial::create([
                                'manufacturing_order_process_id' => $process_id,
                                'serial_number' => $kit_serial,
                                'name' => $kit_serial_result->kit_list_item->name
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

                        return ManufacturingOrderStation::where('id', $station->id)
                            ->with(['process', 'duration'])
                            ->get();
                    }
                    if ($kit_serial_result->kit_list_item_serial_number_status_id === 2) {

                        $serial = ManufacturingOrderSerial::where('serial_number', $kit_serial)
                        ->with(['process'])
                        ->first();

                        $station_result = $serial->process->station;

                        return response([
                            "errors" => [
                                "station_serial_number" => [
                                    $kit_serial . " is already assigned!"
                                ]
                            ],
                            "message" => $kit_serial . ' is already assigned in this top level serial number ' . $station_result->top_level_serial_number . ' (' . $station->name . ')',
                            "station_name" => $station_result->name,
                            "top_level_serial_number_default_assignment" => $station->top_level_serial_number,
                            "top_level_serial_number_current_assignment" => $station_result->top_level_serial_number,
                            "mo_id" => $station->mo_id,
                            "data" => $station
                        ], 422);
                    }
                } else {
                    $serial_result = ManufacturingOrderStation::where('serial_number', $kit_serial)
                    ->where('mo_id', $station->mo_id)
                    ->first();

                    if (!$serial_result) {
                        return response([
                            "errors" => [
                                "station_serial_number" => [
                                    "station_serial_number not found!"
                                ]
                            ],
                            "message" => 'Serial number not found in station!',
                            "data" => []
                        ], 422);
                    }

                    if ($process->ipn_number != $serial_result->product_ref_code) {
                        return response([
                            "errors" => [
                                "station_serial_number" => [
                                    "station_serial_number not match in process ipn!"
                                ]
                            ],
                            "message" => 'Station serial number not match in process!',
                            "data" => []
                        ], 422);
                    }

                    if ($serial_result) {
                        if ($serial_result->manufacturing_order_station_status_id === 3) {
                            if ($serial_result->assign_process_id) { // check if already assigned
                                $assign_process_result = ManufacturingOrderStation::whereHas('process', function ($query) use ($serial_result) {
                                    $query->where('id', $serial_result->assign_process_id);
                                })
                                ->first();
                                return response([
                                    "errors" => [
                                        "station_serial_number" => [
                                            $kit_serial . " is already assigned!"
                                        ]
                                    ],
                                    "message" => $kit_serial . ' is already assigned in this top level serial number ' . $assign_process_result->top_level_serial_number . ' (' . $serial_result->name . ')',
                                    "station_name" => $serial_result->name,
                                    "top_level_serial_number_default_assignment" => $serial_result->top_level_serial_number,
                                    "top_level_serial_number_current_assignment" => $assign_process_result->top_level_serial_number,
                                    "mo_id" => $assign_process_result->mo_id,
                                    "data" => $assign_process_result
                                ], 422);
                            }

                            $update_quantity = DB::table('manufacturing_order_processes')
                            ->where('id', $process_id)
                            ->where('serial_count', '>', 0)
                            ->update([
                                'serial_count' => DB::raw('serial_count - 1')
                            ]);

                            $manufacture_order_serial = ManufacturingOrderSerial::create([
                                'manufacturing_order_process_id' => $process_id,
                                'serial_number' => $kit_serial,
                                'name' => $serial_result->name
                            ]);

                            $serial_result->update([
                                'assign_process_id' => $process_id
                            ]);

                            return ManufacturingOrderStation::where('id', $station->id)
                                ->with(['process', 'duration'])
                                ->get();
                        }
                        return response([
                            "errors" => [
                                "station_serial_number" => [
                                    "station_serial_number not done!"
                                ]
                            ],
                            "message" => $kit_serial. ' is still processing!',
                            "data" => $serial_result
                        ], 422);
                    }
                }

            }
        }

        return ManufacturingOrderStation::where('id', $station->id)
                ->with(['process', 'duration'])
                ->get();
    }

    public function updateSegmentifDone($request, $manufacturing_order_segment_sequence_number)
    {
        // Count how many children are still open

        // manufacturing_order_segment_sequence_number
        // manufacturing_order_station_status_id
        // top_level_serial_number
        // manufacturing_order_segment_id

        $serial_number = $request->input('serial_number');
        $station_id = $request->input('station_id');

        $manufacture_order_station = ManufacturingOrderStation::where('serial_number', $serial_number)
        ->where('manufacturing_order_segment_sequence_number', $manufacturing_order_segment_sequence_number)
        ->when($station_id, fn($q) => $q->where('id', $station_id))
        ->first();

        $count = ManufacturingOrderStation::where('manufacturing_order_station_status_id', '!=', 3)
        ->where('manufacturing_order_segment_sequence_number', $manufacturing_order_segment_sequence_number)
        ->where('top_level_serial_number', $manufacture_order_station->top_level_serial_number)
        ->count();

        // If none are open, mark parent as done
        if ($count === 0) {
            ManufacturingOrderSegment::find($manufacture_order_station->manufacturing_order_segment_id)->update([
                'manufacturing_order_segment_status_id' => 2
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderStation $manufacturingOrderStation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderStation $manufacturingOrderStation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManufacturingOrderStation $manufacturingOrderStation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderStation $manufacturingOrderStation)
    {
        //
    }
}
