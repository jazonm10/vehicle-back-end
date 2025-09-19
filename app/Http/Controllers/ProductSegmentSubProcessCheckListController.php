<?php

namespace App\Http\Controllers;

use App\Models\ProductSegmentSubProcessCheckList;

use Illuminate\Http\Request;

class ProductSegmentSubProcessCheckListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $filter = $request->input('filter');
        $respond = ProductSegmentSubProcessCheckList::where('check_items', 'like', '%'.$filter.'%');
        return $respond->paginate($request->input('per_row'));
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

        $result = new ProductSegmentSubProcessCheckList($request->all());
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
    public function show(ProductSegmentSubProcessCheckList $productSegmentSubProcessCheckList)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductSegmentSubProcessCheckList $productSegmentSubProcessCheckList)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProductSegmentSubProcessCheckList $productSegmentSubProcessCheckList)
    {
        $result = ProductSegmentSubProcessCheckList::find($productSegmentSubProcessCheckList->id);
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
    public function destroy(ProductSegmentSubProcessCheckList $productSegmentSubProcessCheckList)
    {
        //
    }
}
