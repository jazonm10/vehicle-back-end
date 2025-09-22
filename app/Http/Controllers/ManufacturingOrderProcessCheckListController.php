<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderProcessCheckList;
use App\Models\ManufacturingOrderStation;

use Illuminate\Http\Request;

class ManufacturingOrderProcessCheckListController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function view_process(Request $request)
    {
        $manufacturing_order_station_id = $request->input('manufacturing_order_station_id');

        return ManufacturingOrderStation::where('id', $manufacturing_order_station_id)
        ->with(['process'])
        ->first();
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
    public function store(StoreManufacturingOrderProcessCheckListRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderProcessCheckList $manufacturingOrderProcessCheckList)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderProcessCheckList $manufacturingOrderProcessCheckList)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateManufacturingOrderProcessCheckListRequest $request, ManufacturingOrderProcessCheckList $manufacturingOrderProcessCheckList)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderProcessCheckList $manufacturingOrderProcessCheckList)
    {
        //
    }
}
