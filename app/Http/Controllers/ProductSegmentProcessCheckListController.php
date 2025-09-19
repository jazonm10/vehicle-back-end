<?php

namespace App\Http\Controllers;

use App\Models\ProductSegmentProcessCheckList;

use Illuminate\Http\Request;

class ProductSegmentProcessCheckListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $filter = $request->input('filter');
        $product_segment_process_id = $request->input('product_segment_process_id');

        $respond = ProductSegmentProcessCheckList::where(function ($query) use ($filter) {
            $query->where('check_items', 'like', '%'.$filter.'%');
        });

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
            'check_items' => 'required'
        ]);

        $result = new ProductSegmentProcessCheckList($request->all());
        $result->save();

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductSegmentProcessCheckList $productSegmentProcessCheckList)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductSegmentProcessCheckList $productSegmentProcessCheckList)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $result = ProductSegmentProcessCheckList::find($id);
        $result->update([
            'check_items' => $request->input('check_items')
        ]);
        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function view_process_check_list(Request $request)
    {
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProductSegmentProcessCheckList $checkList)
    {
        $checkList->delete();
    }
}
