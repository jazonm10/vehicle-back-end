<?php

namespace App\Http\Controllers;

use App\Models\ProductSegmentProcess;

use Illuminate\Http\Request;

class ProductSegmentProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $product_segment_station_id = $request->input('product_segment_station_id');

        $respond = ProductSegmentProcess::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($product_segment_station_id) {
            $respond->where('product_segment_station_id', $product_segment_station_id);
        }

        return $respond->orderBy('id', 'asc')->get();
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
        $fields = $request->validate([
            'product_segment_station_id' => 'required',
            'name' => 'required'
        ]);

        $result = ProductSegmentProcess::create([
            'product_segment_station_id' => $request->product_segment_station_id,
            'name' => $request->name,
            'ipn_number' => $request->ipn_number,
            'description' => $request->description,
            'serial_quantity' => $request->serial_quantity,
            'product_code' => $request->product_code,
            'is_serial' => $request->is_serial,
            'is_quality' => $request->is_quality,
            'cycle_time' => $request->cycle_time
        ]);

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductSegmentProcess $productSegmentProcess)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductSegmentProcess $productSegmentProcess)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductSegmentProcess $productSegmentProcess)
    {
        $result = ProductSegmentProcess::find($productSegmentProcess->id);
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
    public function destroy(ProductSegmentProcess $productSegmentProcess)
    {
        $productSegmentProcess->delete();
    }
}
