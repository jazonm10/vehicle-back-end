<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrder;
use App\Models\ManufacturingOrderHeader;
use App\Models\Product;
use App\Models\KitList;
use App\Models\ManufacturingOrderSegment;
use App\Models\ManufacturingOrderStation;
use App\Models\ManufacturingOrderStationDuration;
use App\Models\ManufacturingOrderProcess;
use App\Models\ManufacturingOrderProcessDuration;
use App\Models\ManufacturingOrderSerial;
use App\Models\ManufacturingOrderProcessCheckList;
use App\Models\ManufacturingOrderProcessCheckListLog;

use App\Models\ManufacturingOrderSubProcess;
use App\Models\ManufacturingOrderSubProcessInternalPartNumber;
use App\Models\ManufacturingOrderSubProcessTorque;

use Illuminate\Http\Request;

use App\Models\KitListItem;
use App\Models\KitListItemLog;
use App\Models\KitItemSerialNumber;

use App\Models\KitListReceived;
use App\Models\KitListReceivedItem;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Carbon\Carbon;

use Illuminate\Support\Facades\DB;

class ManufacturingOrderController extends Controller implements HasMiddleware
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'clean'])
        ];
    }
    /**
     * Get all manufacture order
     *
     * @OA\Get(
     *     path="/api/manufacuring-order",
     *     summary="",
     *     tags={"Manufacture Order"},
     *     @OA\Parameter(
     *         name="mo_id",
     *         in="query",
     *         required=false,
     *         description="Search mo_id of the manufacture order",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="filter",
     *         in="query",
     *         required=false,
     *         description="Search name of the manufacture order",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="with_segment",
     *         in="query",
     *         required=false,
     *         description="manufacture order with segment",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="with_station",
     *         in="query",
     *         required=false,
     *         description="segment with station - prerequiste for with_segment",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Parameter(
     *         name="with_process",
     *         in="query",
     *         required=true,
     *         description="station with process - prerequiste for with_station",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        // $bom_item = $request->input('bom_item');

        $mo_id = $request->input('mo_id');

        $with_segment = $request->input('with_segment');
        $with_station = $request->input('with_station');
        $with_process = $request->input('with_process');

        $mo_header_id = $request->input('mo_header_id');

        $respond = ManufacturingOrder::where(function ($query) use ($filter) {
            if ($filter) {
                $query->where('description', 'like', '%'.$filter.'%');
            }
        });

        if ($mo_header_id) {
            $respond->where('manufacturing_order_header_id', $mo_header_id);
        }

        if ($mo_id) {
            $respond->where('mo_id', $mo_id);
        }

        if ($with_segment) {
            $respond->with(['segment' => function ($station) use ($with_station, $with_process) {
                if ($with_station) {
                    $station->with(['station' => function ($process) use ($with_process) {
                        if ($with_process) {
                            $process->with(['process']);
                        }
                    }]);
                }
            }]);
        }

        return $respond->with(['status'])
        ->withCount(['process_done', 'process_all'])
        ->paginate($request->input('per_row'));
    }

    public function view_sub_assembly(Request $request)
    {
        $mo_id = $request->input('mo_id');

        $result = ManufacturingOrder::where('mo_id', $mo_id)
        ->with(['status', 'segment'])->first();

        if ($result) {
            return $result;
        }

        return response([
            "errors" => [
                "mo_id" => [
                    $mo_id . ' not found!'
                ]
            ],
            "message" => 'This ' . $mo_id . ' not found!'
        ], 422);
    }

    public function view_mo(Request $request)
    {
        $filter = $request->input('filter');
        $mo_header_id = $request->input('mo_header_id');

        $result = ManufacturingOrder::query();
        // $result->whereNotIn('id', [1]);
        $result->where(function ($query) use ($filter) {
            $query->where('serial_number', 'like', '%'.$filter.'%');
            $query->orWhere('product_name', 'like', '%'.$filter.'%');
            $query->orWhere('mo_id', 'like', '%'.$filter.'%');
        });

        if ($mo_header_id) {
            $result->where('manufacturing_order_header_id', $mo_header_id);
        }

        $posts = $result->with(['segment_for_count', 'status'])
        ->withCount([
            'segment_for_count',
            'segment_for_count as segment_pending' => function ($query) {
                $query->where('manufacturing_order_segment_status_id', 1);
            },
            'segment_for_count as segment_done' => function ($query) {
                $query->where('manufacturing_order_segment_status_id', 2);
            }
        ])
        ->paginate($request->input('per_row'));

        foreach ($posts as $index => $post) {
            $station_count = 0;
            $station_pending = 0;
            $station_done = 0;

            foreach ($post['segment_for_count'] as $segment_for_count) {
                $station_count += $segment_for_count['station_count'];
                $station_pending += $segment_for_count['station_pending'];
                $station_done += $segment_for_count['station_done'];
            }
            $posts[$index]['station_count'] = $station_count;
            $posts[$index]['station_pending'] = $station_pending;
            $posts[$index]['station_done'] = $station_done;
        }

        return $posts;
    }



    public function view_station(Request $request)
    {
        $mo_id = $request->input('mo_id');


        return DB::table('manufacturing_order_stations')
            ->select(
                'sequence_number', 'name', 'mo_id',
                DB::raw("COUNT(CASE WHEN manufacturing_order_station_status_id = 1 THEN 1 END) as pending_count"),
                DB::raw("COUNT(CASE WHEN manufacturing_order_station_status_id = 2 THEN 1 END) as abi_count"),
                DB::raw("COUNT(CASE WHEN manufacturing_order_station_status_id = 3 THEN 1 END) as done_count")
            )
            ->where('mo_id', $mo_id)
            ->where('manufacturing_order_segment_sequence_number', 1)
            ->groupBy('sequence_number', 'name', 'mo_id')
            ->orderBy('sequence_number')
            ->get();
    }

    public function view_station_list(Request $request)
    {
        $mo_id = $request->input('mo_id');
        $sequence_number = $request->input('sequence_number');
        $filter = $request->input('filter');


        $per_row = $request->input('per_row');

        if ($per_row) {
            return ManufacturingOrderStation::where('mo_id', $mo_id)
                ->where('serial_number', 'like', '%'.$filter.'%')
                ->where('sequence_number', $sequence_number)
                ->where('manufacturing_order_segment_sequence_number', 1)
                ->with(['status', 'process', 'product_station'])
                // ->orderBy('sequence_number')
                ->paginate($request->input('per_row'));
        }


        return ManufacturingOrderStation::where('mo_id', $mo_id)
            ->where('serial_number', 'like', '%'.$filter.'%')
            ->where('sequence_number', $sequence_number)
            ->where('manufacturing_order_segment_sequence_number', 1)
            ->with(['status', 'process', 'product_station'])
            // ->orderBy('sequence_number')
            ->get();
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
        $mo_id = $request->input('mo_id');

        $kit_list = KitList::where('mo_id', $mo_id)->first();
        if (!$kit_list) {
            return [
                'message' => 'mo id not found in kit list!'
            ];
        }

        $mo = ManufacturingOrder::where('mo_id', $mo_id)->first();

        if ($mo) {
            return [
                'message' => 'manufacturing order already exist!'
            ];
        }

        $product = Product::where('bom_item', $kit_list->bom_item)
        ->with(['segment' => function ($query) {
            $query->with(['station' => function ($query) {
                $query->with(['process']);
            }]);
        }])
        ->first();

        if (!$product) {
            return [
                'message' => 'product template not found!'
            ];
        }

        $manufacture_order = ManufacturingOrder::create([
            'manufacturing_order_status_id' => 1,
            'product_id' => $product->id,
            'mo_id' => $mo_id,
            'bom_item' => $product->bom_item,
            'bom_revision_number' => $product->bom_revision_number,
        ]);

        $segment = $product->segment;

        foreach ($segment as $segment_key=>$segment_value) {
            $segment_result = ManufacturingOrderSegment::create([
                'manufacturing_order_id' => $manufacture_order->id,
                'manufacturing_order_segment_status_id' => 1,
                'name' => $segment_value['name'],
                'is_traveler' => $segment_value['is_traveler']
            ]);
            $station = $segment_value['station'];
            foreach ($station as $station_key=>$station_value) {

                $ref_code = ManufacturingOrderStation::whereYear('created_at', Carbon::now())
                // ->where('is_serial', 1)
                ->orderBy('id', 'desc')
                ->first();

                $count = 1;
                if (!$ref_code) {
                    $count = 1;
                } else {
                    $count = $ref_code->product_ref_count + 1;
                }

                $date = Carbon::now();

                $product_code = '';
                $product_ref_code = '';

                $is_serial = $station_value['is_serial'];
                if ($is_serial) {
                    $product_code = $station_value['product_code'];
                    $product_ref_code = $product_code . $date->format('y') . chr(64 + $date->format('n')).sprintf("%04s", $count);
                }

                $station_result = ManufacturingOrderStation::create([
                    'manufacturing_order_segment_id' => $segment_result->id,
                    'manufacturing_order_segment_status_id' => 1,
                    'name' => $station_value['name'],
                    'product_ref_code' => $product_code,
                    'product_ref_count' => $count, // 1
                    'is_serial' => $station_value['is_serial'] ?? 0,
                    'serial_number' => $product_ref_code
                ]);

                $process = $station_value['process'];
                foreach ($process as $process_key=>$process_value) {
                    ManufacturingOrderProcess::create([
                        'manufacturing_order_station_id' => $station_result->id,
                        'manufacturing_order_process_status_id' => 1,
                        'name' => $process_value['name'],
                        'ipn_number' => $process_value['ipn_number'],
                        'serial_quantity' => $process_value['serial_quantity'],
                        'serial_count' => $process_value['serial_quantity']
                    ]);
                }

            }
        }

        return [
            'message' => 'manufacturing order created!'
        ];
    }

    /**
     * @OA\Post(
     *     path="/api/scan-mo",
     *     summary="Create a Manufacture Order",
     *     description="Create mo base on template and return details.",
     *     tags={"Manufacture Order"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"mo_id"},
     *             @OA\Property(property="mo_id", type="string", example="CE0000000035855")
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
        $mo_id = $request->input('mo_id');

        $kit_list = KitList::where('mo_id', $mo_id)->first();
        if (!$kit_list) {
            return [
                'message' => 'mo id not found in kit list!'
            ];
        }

        // $mo = ManufacturingOrder::where('mo_id', $mo_id)->first();

        // if ($mo) {
        //     return [
        //         'message' => 'manufacturing order already exist!'
        //     ];
        // }

        $product = Product::where('bom_item', $kit_list->bom_item)
        ->with(['segment' => function ($query) {
            $query->with(['station' => function ($query) {
                $query->with(['process']);
            }]);
        }])
        ->first();

        if (!$product) {
            return [
                'message' => 'product template not found!'
            ];
        }

        $exist = ManufacturingOrder::where('mo_id', $mo_id)
        ->with(['segment' => function ($query) {
            $query->with(['station' => function ($query) {
                $query->with(['process']);
            }]);
        }])
        ->first();

        if ($exist) {
            return $exist;
        }

        $manufacture_order = ManufacturingOrder::create([
            'manufacturing_order_status_id' => 1,
            'product_id' => $product->id,
            'mo_id' => $mo_id,
            'bom_item' => $product->bom_item,
            'bom_revision_number' => $product->bom_revision_number,
        ]);

        $segment = $product->segment;

        foreach ($segment as $segment_key=>$segment_value) {
            $segment_result = ManufacturingOrderSegment::create([
                'manufacturing_order_id' => $manufacture_order->id,
                'manufacturing_order_segment_status_id' => 1,
                'name' => $segment_value['name'],
                'is_traveler' => $segment_value['is_traveler']
            ]);
            $station = $segment_value['station'];
            foreach ($station as $station_key=>$station_value) {

                $ref_code = ManufacturingOrderStation::whereYear('created_at', Carbon::now())
                // ->where('is_serial', 1)
                ->orderBy('id', 'desc')
                ->first();

                $count = 1;
                if (!$ref_code) {
                    $count = 1;
                } else {
                    $count = $ref_code->product_ref_count + 1;
                }

                $date = Carbon::now();

                $product_code = '';
                $product_ref_code = '';

                $is_serial = $station_value['is_serial'];
                if ($is_serial) {
                    $product_code = $station_value['product_code'];
                    $product_ref_code = $product_code . $date->format('y') . chr(64 + $date->format('n')).sprintf("%04s", $count);
                }

                $station_result = ManufacturingOrderStation::create([
                    'manufacturing_order_segment_id' => $segment_result->id,
                    'manufacturing_order_segment_status_id' => 1,
                    'name' => $station_value['name'],
                    'product_ref_code' => $product_code,
                    'product_ref_count' => $count, // 1
                    'is_serial' => $station_value['is_serial'] ?? 0,
                    'serial_number' => $product_ref_code
                ]);

                $process = $station_value['process'];
                foreach ($process as $process_key=>$process_value) {
                    ManufacturingOrderProcess::create([
                        'manufacturing_order_station_id' => $station_result->id,
                        'manufacturing_order_process_status_id' => 1,
                        'name' => $process_value['name'],
                        'ipn_number' => $process_value['ipn_number'],
                        'serial_quantity' => $process_value['serial_quantity'],
                        'serial_count' => $process_value['serial_quantity']
                    ]);
                }

            }
        }

        return ManufacturingOrder::where('mo_id', $mo_id)
        ->with(['segment' => function ($query) {
            $query->with(['station' => function ($query) {
                $query->with(['process']);
            }]);
        }])
        ->first();

        // return [
        //     'message' => 'manufacturing order created!'
        // ];
    }

    public function clean()
    {
        ManufacturingOrderHeader::truncate();
        ManufacturingOrder::truncate();
        ManufacturingOrderSegment::truncate();
        ManufacturingOrderStation::truncate();
        ManufacturingOrderProcess::truncate();
        ManufacturingOrderStationDuration::truncate();
        ManufacturingOrderSerial::truncate();
        ManufacturingOrderSubProcess::truncate();
        ManufacturingOrderSubProcessInternalPartNumber::truncate();

        ManufacturingOrderProcessDuration::truncate();
        ManufacturingOrderProcessCheckList::truncate();
        ManufacturingOrderProcessCheckListLog::truncate();
        ManufacturingOrderSubProcessTorque::truncate();
        KitList::truncate();
        KitListItem::truncate();
        KitListItemLog::truncate();
        KitItemSerialNumber::truncate();

        KitListReceived::truncate();
        KitListReceivedItem::truncate();
    }
    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrder $manufacturingOrder)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrder $manufacturingOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManufacturingOrder $manufacturingOrder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrder $manufacturingOrder)
    {
        //
    }
}
