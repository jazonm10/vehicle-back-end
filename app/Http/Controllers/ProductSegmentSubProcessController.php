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
            // $query->where('name', 'like', '%'.$filter.'%');
            // $query->whereHas('product_segment_sub_process_internal_part_numbers', function ($query) use ($filter) {
            //     $query->where('ipn_number', 'like', '%'.$filter.'%');
            //     $query->orWhere('description', 'like', '%'.$filter.'%');
            // });
            // $query->orWhere('sub_assembly_serial', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($product_segment_process_id) {
            $respond->where('product_segment_process_id', $product_segment_process_id);
        }

        return $respond->with(['product_segment_sub_process_torques',
        'product_segment_sub_process_internal_part_numbers'])->orderBy('id', 'asc')->get();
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
        // $fields = $request->validate([
        //     'product_segment_process_id' => 'required',
        //     'name' => 'required'
        // ]);

        $result = ProductSegmentSubProcess::create([
            'product_segment_process_id' => $request->product_segment_process_id,
            // 'name' => $request->name,
            'ipn_number' => $request->ipn_number,
            'description' => $request->description,
            'serial_quantity' => $request->serial_quantity,
            'product_code' => $request->product_code,
            'is_serial' => $request->is_serial,
            'is_torque' => $request->is_torque,
            'is_chemical' => $request->is_chemical,
            'is_kit_list' => $request->is_kit_list,
            'sub_assembly_serial' => $request->sub_assembly_serial
        ]);

        if ($request->product_segment_sub_process_torques) {
            $result->product_segment_sub_process_torques()->createMany($request->product_segment_sub_process_torques);
        }

        if ($request->product_segment_sub_process_internal_part_numbers) {
            $result->product_segment_sub_process_internal_part_numbers()->createMany($request->product_segment_sub_process_internal_part_numbers);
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

        if ($request->filled('product_segment_sub_process_torques')) {
            $newTorques = collect($request->product_segment_sub_process_torques);
            $existingTorques = $result->product_segment_sub_process_torques;

            // Loop through new ones
            foreach ($newTorques as $torqueData) {
                if (isset($torqueData['id'])) {
                    // Existing record — check for changes
                    $torque = $existingTorques->firstWhere('id', $torqueData['id']);

                    if ($torque) {
                        $torque->fill($torqueData);
                        if ($torque->isDirty()) {
                            $torque->save();
                        }
                    }
                } else {
                    // New record — create it
                    $result->product_segment_sub_process_torques()->create($torqueData);
                }
            }
        }

        if ($request->filled('product_segment_sub_process_internal_part_numbers')) {
            $newParts = collect($request->product_segment_sub_process_internal_part_numbers);
            $existingParts = $result->product_segment_sub_process_internal_part_numbers;

            foreach ($newParts as $partData) {
                if (isset($partData['id'])) {
                    $part = $existingParts->firstWhere('id', $partData['id']);

                    if ($part) {
                        $part->fill($partData);
                        if ($part->isDirty()) {
                            $part->save();
                        }
                    }
                } else {
                    $result->product_segment_sub_process_internal_part_numbers()->create($partData);
                }
            }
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
    public function destroy(ProductSegmentSubProcess $productSegmentSubProcess)
    {
        $productSegmentSubProcess->delete();
    }
}
