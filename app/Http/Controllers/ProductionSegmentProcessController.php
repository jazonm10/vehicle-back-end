<?php

namespace App\Http\Controllers;

use App\Models\ProductionSegmentProcess;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class ProductionSegmentProcessController extends Controller implements HasMiddleware
{
    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show', 'store'])
        ];
    }
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');

        $respond = ProductionSegmentProcess::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        return $respond->get();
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
    public function store(StoreProductionSegmentProcessRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductionSegmentProcess $productionSegmentProcess)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductionSegmentProcess $productionSegmentProcess)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductionSegmentProcessRequest $request, ProductionSegmentProcess $productionSegmentProcess)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductionSegmentProcess $productionSegmentProcess)
    {
        //
    }
}
