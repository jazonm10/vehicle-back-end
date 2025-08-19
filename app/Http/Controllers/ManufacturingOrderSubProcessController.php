<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderSubProcess;
use App\Models\ManufacturingOrderProcess;

use Illuminate\Http\Request;

class ManufacturingOrderSubProcessController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function view_sub_process(Request $request)
    {
        $process_id = $request->input('process_id');

        return ManufacturingOrderProcess::where('id', $process_id)
        ->with(['status', 'sub_process', 'duration'])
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderSubProcess $manufacturingOrderSubProcess)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderSubProcess $manufacturingOrderSubProcess)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManufacturingOrderSubProcess $manufacturingOrderSubProcess)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderSubProcess $manufacturingOrderSubProcess)
    {
        //
    }
}
