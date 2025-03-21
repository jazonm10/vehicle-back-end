<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrder;
use App\Models\ManufacturingOrderItem;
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
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $relation = [];


        $filter = $request->input('filter');
        $with_items = $request->input('with_items');

        if ($with_items) {
            $relation[] = 'manufacturing_order_items';
        }

        $respond = ManufacturingOrder::where('mo_id', 'like', '%'.$filter.'%');
        
        if (!empty($relation)) {
            $respond->with(['manufacturing_order_items']);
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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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

        $items = $request->input('items');
        
        if ($items) {
            if (!empty($items)) {
                
                foreach ($items as $key=>$value) {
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
