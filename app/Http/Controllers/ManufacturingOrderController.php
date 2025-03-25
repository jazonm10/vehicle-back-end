<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrder;
use App\Models\ManufacturingOrderItem;
use App\Models\ManufacturingOrderItemLog;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class ManufacturingOrderController extends Controller implements HasMiddleware
{
    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show', 'store'])
        ];
    }
    /**
     * Get all manufacturing
     * 
     * @OA\Get(
     *     path="/api/manufacturing-order",
     *     summary="Get list of manufacturing order",
     *     tags={"Manufacturing Order"},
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
            $relation[] = 'manufacturing_order_items';
        }

        $respond = ManufacturingOrder::where(function ($query) use ($filter) {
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
            $respond->with(['manufacturing_order_items']);
        }

        return $respond->paginate($request->input('per_row'));
    }

    /**
     * Create a new setting
     * 
     * @OA\Post(
     *     path="/api/manufacturing-order",
     *     summary="Create a new MO",
     *     tags={"Manufacturing Order"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"mo_id", "mo_id"},
     *             required={"pcn_number", "pcn_number"},
     *             required={"bom_item", "bom_item"},
     *             required={"bom_revision_number", "bom_revision_number"},
     *             required={"order_quantity", "order_quantity"},
     *             @OA\Property(property="mo_id", type="string", example="CE0000000035804"),
     *             @OA\Property(property="pcn_numberss", type="string", example="PCN-0001"),
     *             @OA\Property(property="description", type="string", example="TEST MO"),
     *             @OA\Property(property="location", type="string", example="CEBU"),
     *             @OA\Property(property="bom_item", type="string", example="TEST BOM ITEM"),
     *             @OA\Property(property="bom_revision_number", type="string", example="TEST REVISION NUMBER"),
     *             @OA\Property(property="order_quantity", type="string", example="ORDER QUANTITY"),
     *             @OA\Property(property="order_date", type="string", example="2025-01-01"),
     *             @OA\Property(
     *                   property="manufacturing_order_items",
     *                   type="array",
     *                   @OA\Items(
     *                       @OA\Property(property="mo_id", type="string", example="CE0000000035804"),
     *                       @OA\Property(property="item_number", type="string", example="4"),
     *                       @OA\Property(property="group", type="string", example="PCBA"),
     *                       @OA\Property(property="ipn", type="string", example="110-0085-01"),
     *                       @OA\Property(property="description", type="string", example="SECC Board"),
     *                       @OA\Property(property="type", type="string", example="Assembled"),
     *                       @OA\Property(property="manufacturing", type="string", example="BTCPower, Cebu Inc."),
     *                       @OA\Property(property="manufacturing_product_code", type="string", example="110-0085-01"),
     *                       @OA\Property(property="source_location", type="string", example="CEBU2"),
     *                       @OA\Property(property="stock", type="string", example="null"),
     *                       @OA\Property(property="mo_quantity", type="string", example="70"),
     *                       @OA\Property(property="wip_quantity", type="string", example="0"),
     *                       @OA\Property(property="pick_quantity", type="string", example="70"),
     *                       @OA\Property(property="short_quantity", type="string", example="null"),
     *                       @OA\Property(property="unit", type="string", example="PC"),
     *                       @OA\Property(property="invoice_number", type="string", example="null"),
     *                       @OA\Property(property="kitted", type="string", example="null"),
     *                       @OA\Property(property="individual_kitting", type="string", example="null"),
     *                       @OA\Property(property="track", type="string", example="Serialized"),
     *                       @OA\Property(property="rack", type="string", example="null"),
     *                       @OA\Property(property="comment", type="string", example="null")
     *                   )
     *              )
     *         )
     *     ),
     *     @OA\Response(response=201, description="User created"),
     * )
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
        $exist = ManufacturingOrder::where('mo_id', $request->input('mo_id'))
        ->exists();

        if ($exist) {
            return response([
                "errors" => [
                    "mo_id" => [
                        "mo_id already exist"
                    ]
                ],
                "message" => 'Manufacturing Order already exist'
            ], 422);
        }

        $data = $request->all();

        $result = new ManufacturingOrder([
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

        $manufacturing_order_items = $request->input('manufacturing_order_items');
        
        if ($manufacturing_order_items) {
            if (!empty($manufacturing_order_items)) {
                
                foreach ($manufacturing_order_items as $key=>$value) {
                    // return $value['mo_id'];
                    $res_item = ManufacturingOrderItem::create([
                        "manufacturing_order_id" => $result->id,
                        "manufacturing_order_item_type_id" => null,
                        "manufacturing_order_item_status_id" => 1,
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
                        "unit" => $value["unit"],
                        "invoice_number" => $value["invoice_number"],
                        "kitted" => $value["kitted"],
                        "individual_kitting" => $value["individual_kitting"],
                        "track" => $value["track"],
                        "rack" => $value["rack"],
                        "comment" => $value["comment"]
                    ]);

                    ManufacturingOrderItemLog::create([
                        'manufacturing_order_item_id' => $result['id'],
                        'manufacturing_order_item_status_id' => 1,
                        'remarks' => '',
                        'job' => '[]',
                        'manage_user' => $user->id
                    ]);
                }
            }
        }

        
        
        
        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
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
        
        $result = ManufacturingOrder::find($manufacturingOrder->id);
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
    public function destroy(ManufacturingOrder $manufacturingOrder)
    {
        //
    }
}
