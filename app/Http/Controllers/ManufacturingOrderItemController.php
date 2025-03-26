<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderItem;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class ManufacturingOrderItemController extends Controller implements HasMiddleware
{
    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show', 'store', ''])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $relation = [];


        $filter = $request->input('filter');

        $mo_id = $request->input('mo_id');

        $respond = ManufacturingOrderItem::where(function ($query) use ($filter) {
            $query->where('mo_id', 'like', '%'.$filter.'%')
            ->orWhere('ipn', 'like', '%'.$filter.'%')
            ->orWhere('description', 'like', '%'.$filter.'%')
            ->orWhere('type', 'like', '%'.$filter.'%');
        });

        if ($mo_id) {
            $respond->where('mo_id', $mo_id);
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
    public function store(StoreManufacturingOrdeRequestrItemRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderItem $manufacturingOrderItem)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderItem $manufacturingOrderItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManufacturingOrderItem $manufacturingOrderItem)
    {

        $result = ManufacturingOrderItem::find($manufacturingOrderItem->id);
        $result->update($request->all());
        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function scan(Request $request, ManufacturingOrderItem $manufacturingOrderItem)
    {

        $mo_items = ManufacturingOrderItem::find($manufacturingOrderItem->id);

        if ($mo_items->pick_quantity > 0) {
            $mo_items->update([
                'wip_quantity' => $mo_items->wip_quantity + 1,
                'pick_quantity' => $mo_items->pick_quantity - 1
            ]);
        } else {
            return response([
                "errors" => [
                    "pick_quantity" => [
                        "pick_quantity already zero"
                    ]
                ],
                "message" => 'Out of order!'
            ], 422);
        }

        if ($mo_items) {
            return response($mo_items, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderItem $manufacturingOrderItem)
    {
        //
    }
}
