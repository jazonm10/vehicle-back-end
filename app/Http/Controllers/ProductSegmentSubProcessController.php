<?php

namespace App\Http\Controllers;

use App\Models\ProductSegmentSubProcess;

use Illuminate\Http\Request;

class ProductSegmentSubProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $product_segment_process_id = $request->input('product_segment_process_id');

        $respond = ProductSegmentSubProcess::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($product_segment_process_id) {
            $respond->where('product_segment_process_id', $product_segment_process_id);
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
            'product_segment_process_id' => 'required',
            'name' => 'required'
        ]);

        $result = ProductSegmentSubProcess::create([
            'product_segment_process_id' => $request->product_segment_process_id,
            'name' => $request->name,
            'ipn_number' => $request->ipn_number,
            'description' => $request->description,
            'serial_quantity' => $request->serial_quantity,
            'product_code' => $request->product_code,
            'is_serial' => $request->is_serial,
            'is_torque' => $request->is_torque,
            'is_chemical' => $request->is_chemical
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
    public function show(ProductSegmentSubProcess $productSegmentSubProcess)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductSegmentSubProcess $productSegmentSubProcess)
    {
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductSegmentSubProcess $productSegmentSubProcess)
    {

        $result = ProductSegmentSubProcess::find($productSegmentSubProcess->id);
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
    public function destroy(ProductSegmentSubProcess $productSegmentSubProcess)
    {
        $productSegmentSubProcess->delete();
    }
}
