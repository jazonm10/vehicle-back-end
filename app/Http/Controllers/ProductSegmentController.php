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
        $order_by = $request->input('order_by');

        $respond = ProductSegment::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($product_id) {
            $respond->where('product_id', $product_id);
        }


        if ($order_by) {
            return $respond->with(['station'])
            ->orderBy($order_by, 'asc')
            ->get();
        } else {
            return $respond->with(['station'])
            ->orderBy('id', 'asc')
            ->get();
        }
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
            'product_id' => 'required',
            'name' => 'required'
        ]);

        $sequence_number = 1;

        $product_segment = ProductSegment::where('product_id', $request->product_id)
            ->orderBy('id', 'desc')
            ->first();

        if (!$product_segment) {
            $sequence_number = 1;
        } else {
            $sequence_number = $product_segment->sequence_number + 1;
        }

        $result = ProductSegment::create([
            'product_id' => $request->product_id,
            'sequence_number' => $sequence_number,
            'name' => $request->name,
            'description' => $request->description,
            'product_code' => $request->product_code,
            'is_serial' => $request->is_serial
        ]);

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function sequence(Request $request)
    {
        $sequence = $request->input('sequence');

        foreach ($sequence as $key=>$value) {

            $result = ProductSegment::find($value['id']);
            $result->update([
                'sequence_number' => $value['sequence_number'] + 1
            ]);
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
        $result = ProductSegment::find($productSegment->id);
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
    public function destroy(ProductSegment $productSegment)
    {
        $productSegment->delete();
    }
}
