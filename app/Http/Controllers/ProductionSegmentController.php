<?php

namespace App\Http\Controllers;

use App\Models\ProductionSegment;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class ProductionSegmentController extends Controller implements HasMiddleware
{

    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show', 'store'])
        ];
    }

    /**
     * Get all production segment with process
     * 
     * @OA\Get(
     *     path="/api/production-segment",
     *     summary="",
     *     tags={"Production Segment"},
     *     @OA\Parameter(
     *         name="filter",
     *         in="query",
     *         required=false,
     *         description="Search name of the production segment",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="id",
     *         in="query",
     *         required=false,
     *         description="The id of the production segment",
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $product_id = $request->input('product_id');

        $respond = ProductionSegment::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($product_id) {
            $respond->where('product_id', $product_id);
        }

        return $respond->with(['process'])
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductionSegment $productionSegment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductionSegment $productionSegment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductionSegment $productionSegment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductionSegment $productionSegment)
    {
        //
    }
}
