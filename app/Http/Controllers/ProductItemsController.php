<?php

namespace App\Http\Controllers;

use App\Models\ProductItems;
use Illuminate\Http\Request;

class ProductItemsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $filter = $request->input('filter');
        $respond = ProductItems::where('name', 'like', '%'.$filter.'%');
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
            'name' => 'required|unique:product_items|max:255'
        ]);

        $result = new ProductItems($request->all());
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
    public function show(ProductItems $productItems)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductItems $productItems)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $result = ProductItems::find($id);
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
    public function destroy(ProductItems $productItems)
    {
        //
    }
}
