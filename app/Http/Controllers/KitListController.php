<?php

namespace App\Http\Controllers;

use App\Models\KitList;
use App\Models\KitListItem;
use App\Models\KitItemSerialNumber;
use App\Models\KitListItemLog;

use App\Models\KitListReceived;
use App\Models\KitListReceivedItem;

use App\Models\ManufacturingOrderHeader;
use App\Models\ManufacturingOrder;
use App\Models\Product;
use App\Models\ManufacturingOrderSegment;
use App\Models\ManufacturingOrderStation;
use App\Models\ManufacturingOrderProcess;
use App\Models\ManufacturingOrderProcessCheckList;

use App\Models\ManufacturingOrderSubProcess;
use App\Models\ManufacturingOrderSubProcessInternalPartNumber;
use App\Models\ManufacturingOrderSubProcessTorque;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Carbon\Carbon;

use Illuminate\Http\Request;

use App\Jobs\CreateManufacturingOrder;

class KitListController extends Controller implements HasMiddleware
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show', 'store'])
        ];
    }

    /**
     * Get all kit list
     *
     * @OA\Get(
     *     path="/api/kit-list",
     *     summary="",
     *     tags={"Kit List"},
     *     @OA\Parameter(
     *         name="mo_id",
     *         in="query",
     *         required=false,
     *         description="The mo_id of the kit list",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="with_items",
     *         in="query",
     *         required=false,
     *         description="The with_items of the kit item list",
     *         @OA\Schema(type="integer", example=0)
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index(Request $request)
    {

        $relation = [];


        $filter = $request->input('filter');

        $mo_id = $request->input('mo_id');

        $with_items = $request->input('with_items');

        if ($with_items) {
            $relation[] = 'kit_list_items';
        }

        $relation[] = 'status';

        $respond = KitList::where(function ($query) use ($filter) {
            $query->where('mo_id', 'like', '%'.$filter.'%')
            ->orWhere('pcn_number', 'like', '%'.$filter.'%')
            ->orWhere('description', 'like', '%'.$filter.'%')
            ->orWhere('location', 'like', '%'.$filter.'%')
            ->orWhere('bom_item', 'like', '%'.$filter.'%')
            ->orWhere('bom_revision_number', 'like', '%'.$filter.'%')
            ->orWhere('order_quantity', 'like', '%'.$filter.'%')
            ->orWhere('order_date', 'like', '%'.$filter.'%');
        });

        if ($mo_id) {
            $respond->where('mo_id', $mo_id);
        }

        if (!empty($relation)) {
            $respond->with($relation);
        }

        return $respond->paginate($request->input('per_row'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function store_backup(Request $request)
    {
        $exist = KitList::where('mo_id', $request->input('mo_id'))->first();

        if ($exist) {
            return response([
                "errors" => [
                    "mo_id" => ["mo_id already exist"]
                ],
                "message" => 'Manufacturing Order already exist',
                "kit_list_status_id" => $exist->kit_list_status_id,
                "id" => $exist->id
            ], 422);
        }

        $product = Product::where('bom_item', $request->input('bom_item'))
            ->where('bom_revision_number', $request->input('bom_revision_number'))
            ->first();

        if (!$product) {
            return response([
                "errors" => [
                    "product_template_id" => ["product template not found!"]
                ],
                "message" => 'Product Template Not Found!'
            ], 422);
        }

        // Dispatch to queue
        CreateManufacturingOrder::dispatch($request->all());

        return response(['message' => 'Kit List is being processed.'], 202);
    }
    public function store(Request $request)
    {

        // $mo_id = $request->input('mo_id');
        // $bom_item = $request->input('bom_item');

        // return $product = Product::where('bom_item', $bom_item)
        // ->with(['segment' => function ($query) {
        //     $query->with(['station' => function ($query) {
        //         $query->with(['process' => function ($query) {
        //             $query->with(['sub_process']);
        //         }]);
        //         // $query->with(['process']);
        //     }]);
        // }])
        // ->first();

        $exist = KitList::where('mo_id', $request->input('mo_id'))
        ->first();

        if ($exist) {
            return response([
                "errors" => [
                    "mo_id" => [
                        "mo_id already exist"
                    ]
                ],
                "message" => 'Manufacturing Order already exist',
                "kit_list_status_id" => $exist->kit_list_status_id,
                "id" => $exist->id
            ], 422);
        }

        $product = Product::where('bom_item', $request->input('bom_item'))
        ->where('bom_revision_number', $request->input('bom_revision_number'))
        ->with(['segment' => function ($query) {
            $query->with(['station' => function ($query) {
                $query->with(['process' => function ($query) {
                    $query->with(['sub_process' => function ($query) {
                        $query->with([
                            'product_segment_sub_process_torques',
                            'product_segment_sub_process_internal_part_numbers'
                        ]);
                    }, 'check_list']);
                }]);
            }]);
        }])
        ->first();

        if (!$product) {
            return response([
                "errors" => [
                    "product_template_id" => [
                        "product template not found!"
                    ]
                ],
                "message" => 'Product Template Not Found!'
            ], 422);
        }

        if ($product->product_status_id === 1) {
            return response([
                "errors" => [
                    "product_template_id" => [
                        "product template is not release!"
                    ]
                ],
                "message" => 'Product Template Not Release!'
            ], 422);
        }

        $data = $request->all();

        $result = new KitList([
            "kit_list_type_id" => null,
            "kit_list_status_id" => 1,
            "mo_id" => $data["mo_id"],
            "pcn_number" => $data["pcn_number"],
            "description" => $data["description"],
            "location" => $data["location"],
            "bom_item" => $data["bom_item"],
            "bom_revision_number" => $data["bom_revision_number"],
            "order_quantity" => $data["order_quantity"],
            "order_date" => $data["order_date"],
            'is_build_america_buy_america' => $product->is_build_america_buy_america
        ]);
        $result->save();

        $received = KitListReceived::create([
            'kit_list_id' => $result->id,
            'kit_list_received_status_id' => 1,
            'received_by' => 1
            // 'received_by' => auth()->user()->id
        ]);

        $manufacturing_order_header = ManufacturingOrderHeader::create([
            'kit_list_id' => $result->id,
            'manufacturing_order_header_status_id' => 1,
            'ref_number' => $data["mo_id"],
            'ref_number_count' => 1,
            'product_id' => $product->id,
            'product_name' => $data["description"],
            'mo_id' => $data["mo_id"],
            'bom_item' => $data["bom_item"],
            'bom_revision_number' => $data["bom_revision_number"],
            'is_build_america_buy_america' => $data["is_build_america_buy_america"]
        ]);

        $this->generate_serial_key($request, $manufacturing_order_header, $product);

        $kit_list_items = $request->input('kit_list_items');

        if ($kit_list_items) {
            if (!empty($kit_list_items)) {

                foreach ($kit_list_items as $key=>$value) {
                    $res_item = KitListItem::create([
                        "kit_list_id" => $result->id,
                        "kit_list_item_type_id" => null,
                        "kit_list_item_status_id" => 1,
                        "mo_id" => $value["mo_id"],
                        "item_number" => $value["item_number"],
                        "group" => $value["group"],
                        "ipn" => $value["ipn"],
                        "description" => $value["description"],
                        "type" => $value["type"],
                        "manufacturing" => $value["manufacturing"],
                        "manufacturing_product_code" => $value["manufacturing_product_code"],
                        "source_location" => $value["source_location"],
                        "stock" => $value["stock"],
                        "unit_quantity" => $value["unit_quantity"],
                        "mo_quantity" => $value["mo_quantity"],
                        "wip_quantity" => $value["wip_quantity"],
                        "pick_quantity" => $value["pick_quantity"],
                        "short_quantity" => $value["short_quantity"],

                        "kit_quatity" => 0,
                        "received_quantity" => 0,
                        "used_quantity" => 0,
                        "reject_quantity" => 0,

                        "unit" => $value["unit"],
                        "invoice_number" => $value["invoice_number"],
                        "kitted" => $value["kitted"],
                        "individual_kitting" => $value["individual_kitting"],
                        "track" => $value["track"],
                        "rack" => $value["rack"],
                        "comment" => $value["comment"]
                    ]);

                    KitListReceivedItem::create([
                        'kit_list_received_id' => $received->id,
                        'kit_list_item_id' => $res_item->id,
                        'kit_list_received_item_status_id' => 1,
                        'received_quantity' => $value["mo_quantity"],
                        'short_quantity' => 0,
                        'actual_quantity' => $value["mo_quantity"],
                        'used_quantity' => 0
                    ]);

                    // auto generate kit serial
                    // $mo_quantity = (int) $value["mo_quantity"];
                    $mo_quantity = 20;
                    // $serialized = $value["track"];
                    // if (in_array($serialized, ['Serialized', 'Common Item - Not Tracked'])) {
                        for ($i = 0; $i < $mo_quantity; $i++) {

                            KitItemSerialNumber::create([
                                'kit_list_item_id' => $res_item->id,
                                'kit_list_item_serial_number_status_id' => 1,
                                'kit_list_part_serial_number' => $this->generateSerial(),
                                'is_scan' => 1
                            ]);
                        }
                    // }

                    KitListItemLog::create([
                        'kit_list_item_id' => $result['id'],
                        'kit_list_item_status_id' => 1,
                        'remarks' => '',
                        'job' => '[]',
                        'manage_user' => 1
                    ]);
                }
            }
        }


        $deserialized = $request->input('deserialized');
        if ($deserialized) {
            return response(json_decode($result, true), 201);
        }

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function scan_kit_list(Request $request)
    {

        set_time_limit(0);

        $exist = KitList::where('mo_id', $request->input('mo_id'))
        ->first();

        if ($exist) {
            return response([
                "errors" => [
                    "mo_id" => [
                        "mo_id already exist"
                    ]
                ],
                "message" => 'Manufacturing Order already exist',
                "kit_list_status_id" => $exist->kit_list_status_id,
                "id" => $exist->id
            ], 422);
        }

        $product = Product::where('bom_item', $request->input('bom_item'))
        ->where('bom_revision_number', $request->input('bom_revision_number'))
        ->with(['segment' => function ($query) {
            $query->with(['station' => function ($query) {
                $query->with(['process']);
            }]);
        }])
        ->first();

        if (!$product) {
            return response([
                "errors" => [
                    "product_template_id" => [
                        "product template not found!"
                    ]
                ],
                "message" => 'Product Template Not Found!'
            ], 422);
        }



        $data = $request->all();

        $result = new KitList([
            "kit_list_type_id" => null,
            "kit_list_status_id" => 1,
            "mo_id" => $data["mo_id"],
            "pcn_number" => $data["pcn_number"],
            "description" => $data["description"],
            "location" => $data["location"],
            "bom_item" => $data["bom_item"],
            "bom_revision_number" => $data["bom_revision_number"],
            "order_quantity" => $data["order_quantity"],
            "order_date" => $data["order_date"]
        ]);
        $result->save();

        $this->generate_serial_key($request);

        $kit_list_items = $request->input('kit_list_items');

        if ($kit_list_items) {
            if (!empty($kit_list_items)) {

                foreach ($kit_list_items as $key=>$value) {
                    $res_item = KitListItem::create([
                        "kit_list_id" => $result->id,
                        "kit_list_item_type_id" => null,
                        "kit_list_item_status_id" => 1,
                        "mo_id" => $value["mo_id"],
                        "item_number" => $value["item_number"],
                        "group" => $value["group"],
                        "ipn" => $value["ipn"],
                        "description" => $value["description"],
                        "type" => $value["type"],
                        "manufacturing" => $value["manufacturing"],
                        "manufacturing_product_code" => $value["manufacturing_product_code"],
                        "source_location" => $value["source_location"],
                        "stock" => $value["stock"],
                        "unit_quantity" => $value["unit_quantity"],
                        "mo_quantity" => $value["mo_quantity"],
                        "wip_quantity" => $value["wip_quantity"],
                        "pick_quantity" => $value["pick_quantity"],
                        "short_quantity" => $value["short_quantity"],

                        "kit_quatity" => 0,
                        "received_quantity" => 0,
                        "used_quantity" => 0,
                        "reject_quantity" => 0,

                        "unit" => $value["unit"],
                        "invoice_number" => $value["invoice_number"],
                        "kitted" => $value["kitted"],
                        "individual_kitting" => $value["individual_kitting"],
                        "track" => $value["track"],
                        "rack" => $value["rack"],
                        "comment" => $value["comment"]
                    ]);


                    $mo_quantity = 10;

                    for ($i = 0; $i < $mo_quantity; $i++) {

                        KitItemSerialNumber::create([
                            'kit_list_item_id' => $res_item->id,
                            'kit_list_item_serial_number_status_id' => 1,
                            'kit_list_part_serial_number' => $this->generateSerial(),
                            'is_scan' => 1
                        ]);
                    }

                    KitListItemLog::create([
                        'kit_list_item_id' => $result['id'],
                        'kit_list_item_status_id' => 1,
                        'remarks' => '',
                        'job' => '[]',
                        'manage_user' => 1
                    ]);
                }
            }
        }


        $deserialized = $request->input('deserialized');
        if ($deserialized) {
            return response(json_decode($result, true), 201);
        }

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function generate_serial_key($request, $manufacturing_order_header, $product)
    {
        $date = Carbon::now();
        $mo_id = $request->input('mo_id');
        $bom_item = $request->input('bom_item');
        $bom_revision_number = $request->input('bom_revision_number');
        $order_quantity = (int) $request->input('order_quantity');
        $is_build_america_buy_america = (int) $request->input('is_build_america_buy_america');

        // $product = Product::where('bom_item', $bom_item)
        // ->with(['segment' => function ($query) {
        //     $query->with(['station' => function ($query) {
        //         $query->with(['process' => function ($query) {
        //             $query->with(['sub_process']);
        //         }]);
        //         // $query->with(['process']);
        //     }]);
        // }])
        // ->first();

        for ($i = 0; $i < $order_quantity; $i++) {
            $mo_product_code = $product->product_code;

            $mo_ref_code = ManufacturingOrder::whereYear('created_at', Carbon::now())
            ->where('product_ref_code', $mo_product_code)
            ->orderBy('id', 'desc')
            ->first();

            $mo_product_count = 0;
            $mo_product_ref_code = null;

            if (!$mo_ref_code) {
                $mo_product_count = 1;
            } else {
                $mo_product_count = $mo_ref_code->product_ref_count + 1;
            }
            $mo_product_ref_code = $mo_product_code . $date->format('y') . chr(64 + $date->format('n')).sprintf("%04s", $mo_product_count);

            $manufacture_order = ManufacturingOrder::create([
                'manufacturing_order_header_id' => $manufacturing_order_header->id,
                'manufacturing_order_status_id' => 1,
                'product_id' => $product->id,
                'product_name' => $product->description,
                'mo_id' => $mo_id,
                'bom_item' => $bom_item,
                'bom_revision_number' => $bom_revision_number,
                'serial_number' => $mo_product_ref_code,
                'product_ref_code' => $mo_product_code ?? null,
                'product_ref_count' => $mo_product_count,
                'is_build_america_buy_america' => $is_build_america_buy_america
            ]);

            $segment = $product->segment;

            foreach ($segment as $segment_key=>$segment_value) {
                $segment_result = ManufacturingOrderSegment::create([
                    'manufacturing_order_id' => $manufacture_order->id,
                    'sequence_number' => $segment_value['sequence_number'],
                    'manufacturing_order_segment_status_id' => 1,
                    'name' => $segment_value['name'],
                    'is_build_america_buy_america' => $is_build_america_buy_america,
                    'is_traveler' => $segment_value['is_traveler']
                ]);
                // $is_any = $segment_value['is_any'];
                $station = $segment_value['station'];
                foreach ($station as $station_key=>$station_value) {

                    $ref_code = ManufacturingOrderStation::whereYear('created_at', Carbon::now())
                    // ->where('is_serial', 1)
                    ->where('product_ref_code', $station_value['product_code'])
                    ->orderBy('id', 'desc')
                    ->first();

                    $count = 1;

                    $product_code = '';
                    $product_ref_code = '';

                    // $segment_id = $segment_value['id'];
                    if ($segment_key == 0) {

                        if (!$ref_code) {
                            $count = 1;
                        } else {
                            $count = $ref_code->product_ref_count + 1;
                        }

                        $is_serial = $station_value['is_serial'];
                        if ($is_serial) {
                            $product_code = $station_value['product_code'];
                            $product_ref_code = $product_code . $date->format('y') . chr(64 + $date->format('n')).sprintf("%04s", $count);
                        }

                        $station_result = ManufacturingOrderStation::create([
                            'manufacturing_order_id' => $manufacture_order->id,
                            'manufacturing_order_segment_id' => $segment_result->id,
                            'manufacturing_order_segment_sequence_number' => $segment_value['sequence_number'],
                            'manufacturing_order_station_status_id' => 1,
                            'sequence_number' => $station_value['sequence_number'],
                            'mo_id' => $mo_id,
                            'name' => $station_value['name'],
                            'product_station_id' => $station_value['id'],
                            'product_ref_code' => $product_code,
                            'product_ref_count' => $count, // 1
                            'is_serial' => $station_value['is_serial'] ?? 0,
                            'serial_number' => $product_ref_code,
                            'top_level_serial_number' => $mo_product_ref_code,
                            'is_build_america_buy_america' => $is_build_america_buy_america,
                            'license_id' => $station_value['license_id']
                        ]);
                    } else {
                        $station_result = ManufacturingOrderStation::create([
                            'manufacturing_order_id' => $manufacture_order->id,
                            'manufacturing_order_segment_id' => $segment_result->id,
                            'manufacturing_order_segment_sequence_number' => $segment_value['sequence_number'],
                            'manufacturing_order_station_status_id' => 1,
                            'sequence_number' => $station_value['sequence_number'],
                            'mo_id' => $mo_id,
                            'name' => $station_value['name'],
                            'product_station_id' => $station_value['id'],
                            'product_ref_code' => $mo_product_code,
                            'product_ref_count' => $mo_product_count, // 1
                            'is_serial' => $station_value['is_serial'] ?? 0,
                            'serial_number' => $mo_product_ref_code,
                            'top_level_serial_number' => $mo_product_ref_code,
                            'is_build_america_buy_america' => $is_build_america_buy_america,
                            'license_id' => $station_value['license_id']
                        ]);
                    }


                    // $station_result = ManufacturingOrderStation::create([
                    //     'manufacturing_order_segment_id' => $segment_result->id,
                    //     'manufacturing_order_station_status_id' => 1,
                    //     'mo_id' => $mo_id,
                    //     'name' => $station_value['name'],
                    //     'product_ref_code' => $product_code,
                    //     'product_ref_count' => $count, // 1
                    //     'is_serial' => $station_value['is_serial'] ?? 0,
                    //     'serial_number' => $product_ref_code
                    // ]);

                    $process = $station_value['process'];
                    foreach ($process as $process_key=>$process_value) {
                        $process_result = ManufacturingOrderProcess::create([
                            'manufacturing_order_id' => $manufacture_order->id,
                            'manufacturing_order_station_id' => $station_result->id,
                            'manufacturing_order_process_status_id' => 1,
                            'name' => $process_value['name'],
                            'is_build_america_buy_america' => $is_build_america_buy_america,
                            'is_quality' => $process_value['is_quality'],
                            'cycle_time' => $process_value['cycle_time']
                        ]);

                        $sub_process = $process_value['sub_process'];
                        foreach ($sub_process as $sub_process_key=>$sub_process_value) {

                            $sub_process_result = ManufacturingOrderSubProcess::create([
                                'manufacturing_order_id' => $manufacture_order->id,
                                'manufacturing_order_station_id' => $station_result->id,
                                'manufacturing_order_process_id' => $process_result->id,
                                'manufacturing_order_process_status_id' => 1,
                                'sub_assembly_serial' => $sub_process_value['sub_assembly_serial'],
                                'description' => $sub_process_value['description'],
                                'ipn_number' => $sub_process_value['ipn_number'],
                                'is_torque' => $sub_process_value['is_torque'],
                                'is_serial' => $sub_process_value['is_serial'],
                                'is_kit_list' => $sub_process_value['is_kit_list'],
                                'serial_quantity' => $sub_process_value['serial_quantity'],
                                'serial_count' => $sub_process_value['serial_quantity'],
                                'is_chemical' => $sub_process_value['is_chemical'],
                            ]);

                            $part_number = $sub_process_value['product_segment_sub_process_internal_part_numbers'];
                            $torque = $sub_process_value['product_segment_sub_process_torques'];

                            foreach ($part_number as $partKey=>$partValue) {
                                ManufacturingOrderSubProcessInternalPartNumber::create([
                                    'manufacturing_order_sub_process_id' => $sub_process_result->id,
                                    'product_segment_sub_process_id' => $sub_process_value['id'],
                                    'ipn_number' => $partValue['ipn_number'],
                                    'description' => $partValue['description']
                                ]);
                            }

                            foreach ($torque as $torqueKey=>$torqueValue) {
                                ManufacturingOrderSubProcessTorque::create([
                                    'manufacturing_order_sub_process_id' => $sub_process_result->id,
                                    'product_segment_sub_process_id' => $sub_process_value['id'],
                                    'torque_name' => $torqueValue['torque_name'],
                                    'min' => $torqueValue['min'],
                                    'max' => $torqueValue['max'],
                                    'value' => 0
                                ]);
                            }

                        }

                        $check_list = $process_value['check_list'];
                        foreach ($check_list as $check_list_key=>$check_list_value) {

                            ManufacturingOrderProcessCheckList::create([
                                'manufacturing_order_id' => $manufacture_order->id,
                                'manufacturing_order_station_id' => $station_result->id,
                                'manufacturing_order_process_id' => $process_result->id,
                                'manufacturing_order_process_check_list_status_id' => 1,
                                'check_items' => $check_list_value['check_items']
                            ]);

                        }

                    }

                }
            }

        }
    }



    public function generateSerial($length = 8) {
        $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        return substr(str_shuffle(str_repeat($characters, $length)), 0, $length);
    }

    /**
     * Get a specific kit list
     *
     * @OA\Get(
     *     path="/api/kit-list/{id}",
     *     summary="",
     *     tags={"Kit List"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Kit List found"),
     * )
     */
    public function show($id)
    {

        $result = KitList::with(['kit_list_items'])->find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }
        return response()->json($result, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KitList $kitList)
    {
        //
    }
    public function update(Request $request, KitList $kitList)
    {
        $result = KitList::find($kitList->id);
        $result->update($request->all());
        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KitList $kitList)
    {
        //
    }
}
