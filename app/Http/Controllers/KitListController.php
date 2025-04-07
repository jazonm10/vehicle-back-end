<?php

namespace App\Http\Controllers;

use App\Models\KitList;
use App\Models\KitListItem;
use App\Models\KitListItemLog;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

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
     *         @OA\Schema(type="integer")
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
    public function store(Request $request)
    {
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
