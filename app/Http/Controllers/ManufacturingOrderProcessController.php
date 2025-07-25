<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderStation;
use App\Models\ManufacturingOrderProcess;

use Illuminate\Http\Request;

class ManufacturingOrderProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $manufacturing_order_station_id = $request->input('manufacturing_order_station_id');

        $respond = ManufacturingOrderProcess::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($manufacturing_order_station_id) {
            $respond->where('manufacturing_order_station_id', $manufacturing_order_station_id);
        }

        return $respond->with(['serial'])->orderBy('id', 'asc')->get();
    }

    public function view_process(Request $request)
    {
        $manufacturing_order_station_id = $request->input('manufacturing_order_station_id');

        return ManufacturingOrderStation::where('manufacturing_order_station_id', $manufacturing_order_station_id)
        ->with(['duration', 'process'])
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
    public function store(StoreManufacturingOrderProcessRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderProcess $manufacturingOrderProcess)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderProcess $manufacturingOrderProcess)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateManufacturingOrderProcessRequest $request, ManufacturingOrderProcess $manufacturingOrderProcess)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderProcess $manufacturingOrderProcess)
    {
        //
    }
}
