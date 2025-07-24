<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderHeader;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ManufacturingOrderHeaderController extends Controller implements HasMiddleware
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'clean'])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $filter = $request->input('filter');

        $result = ManufacturingOrderHeader::query();
        // $result->whereNotIn('id', [1]);
        $result->where(function ($query) use ($filter) {
            $query->where('ref_number', 'like', '%'.$filter.'%');
            $query->orWhere('product_name', 'like', '%'.$filter.'%');
            $query->orWhere('mo_id', 'like', '%'.$filter.'%');
        });

        return $result->with(['manufacturing_order', 'status'])
        ->withCount([
            'manufacturing_order',
            'manufacturing_order as pending' => function ($query) {
                // $query->where('manufacturing_order_status_id', 1);
                $query->whereHas('segment', function ($query) {
                    $query->where('manufacturing_order_segment_status_id', 1);
                });
            },
            'manufacturing_order as done' => function ($query) {
                // $query->where('manufacturing_order_status_id', 2);
                $query->whereHas('segment', function ($query) {
                    $query->where('manufacturing_order_segment_status_id', 3);
                });
            }
        ])
        ->paginate($request->input('per_row'));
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
    public function store(StoreManufacturingOrderHeaderRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderHeader $manufacturingOrderHeader)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderHeader $manufacturingOrderHeader)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateManufacturingOrderHeaderRequest $request, ManufacturingOrderHeader $manufacturingOrderHeader)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderHeader $manufacturingOrderHeader)
    {
        //
    }
}
