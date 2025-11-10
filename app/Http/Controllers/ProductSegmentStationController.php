<?php

namespace App\Http\Controllers;

use App\Models\ProductSegmentStation;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

use Illuminate\Http\Request;

class ProductSegmentStationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $product_segment_id = $request->input('product_segment_id');

        $respond = ProductSegmentStation::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($product_segment_id) {
            $respond->where('product_segment_id', $product_segment_id);
        }

        return $respond->with(['process', 'license', 'media'])->orderBy('id', 'asc')->get();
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
            'product_segment_id' => 'required',
            'name' => 'required'
            // 'product_code' => 'required'
        ]);

        $sequence_number = 1;

        $product_segment_station = ProductSegmentStation::where('product_segment_id', $request->product_segment_id)
            ->orderBy('id', 'desc')
            ->first();

        if (!$product_segment_station) {
            $sequence_number = 1;
        } else {
            $sequence_number = $product_segment_station->sequence_number + 1;
        }

        $result = ProductSegmentStation::create([
            'product_segment_id' => $request->product_segment_id,
            'sequence_number' => $sequence_number,
            'name' => $request->name,
            'description' => $request->description,
            'product_code' => $request->product_code,
            'license_id' => $request->license_id,
            'is_serial' => $request->is_serial
        ]);

        $file = $request->hasFile('file');
        if ($file) {
            // $result->addMedia($request->file('file'))
            // ->toMediaCollection('product-station', 'product-station');
            $result->addMedia($request->file('file'))
            ->toMediaCollection('product-template');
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
    public function show(ProductSegmentStation $productSegmentStation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductSegmentStation $productSegmentStation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductSegmentStation $productSegmentStation)
    {

        $result = ProductSegmentStation::find($productSegmentStation->id);
        $result->update([
            'name' => $request->name,
            'description' => $request->description,
            'product_code' => $request->product_code,
            'license_id' => $request->license_id ?? 0,
            'is_serial' => $request->is_serial
        ]);

        $file = $request->hasFile('file');
        if ($file) {
            // $result->clearMediaCollection('product-station'); // Delete old image
            // $result->addMedia($request->file('file'))
            // ->toMediaCollection('product-station', 'product-station'); // Add new image
            $result->clearMediaCollection('product-template'); // Delete old image
            $result->addMedia($request->file('file'))
            ->toMediaCollection('product-template');
        }

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductSegmentStation $productSegmentStation)
    {
        $productSegmentStation->delete();
    }


    // public function download($request)
    // {
    //     return Media::find($request->id);
    //     return response()->download($mediaItem->getPath(), $mediaItem->file_name);
    // }

    public function download(Media $mediaItem)
    {
        return response()->download($mediaItem->getPath(), $mediaItem->file_name);
    }
}
