<?php

namespace App\Http\Controllers;

use App\Models\ProductSegment;

use Illuminate\Http\Request;

class ProductSegmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $product_id = $request->input('product_id');

        $respond = ProductSegment::where(function ($query) use ($filter) {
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
    public function show(ProductSegment $productSegment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductSegment $productSegment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductSegment $productSegment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductSegment $productSegment)
    {
        //
    }
}
