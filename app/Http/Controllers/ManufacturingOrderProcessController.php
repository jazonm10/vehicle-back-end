<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderStation;
use App\Models\ManufacturingOrderProcess;
use App\Models\ManufacturingOrderProcessDuration;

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
    public function store(Request $request)
    {
        //
    }

    public function scan(Request $request)
    {

        $sequence_number = $request->input('sequence_number');
        $serial_number = $request->input('serial_number');

        // return [
        //     'serial_number' => $serial_number,
        //     'sequence_number' => $sequence_number
        // ];

        return ManufacturingOrderStation::where('serial_number', $serial_number)
        ->when($sequence_number, fn($q) => $q->where('id', $sequence_number))
        ->with(['process'])
        ->orderByDesc('id')
        ->get();
    }

    public function process(Request $request)
    {
        $status = $request->input('status', 'START_TIME');
        $process_id = $request->input('process_id');
        $remarks = $request->input('remarks', 'No Remarks');

        if (!in_array($status, ['START_TIME', 'PAUSE_TIME', 'END_TIME'])) {
            return response([
                "errors" => [
                    "status" => [
                        $status . " is not found!"
                    ]
                ],
                "message" => $status . " is not found!"
            ], 422);
        }

        $process = ManufacturingOrderProcess::where('id', $process_id)
        // ->with(['status', 'duration'])
        // ->with(['n'])
        ->first();

        if (!$process) {
            return response([
                "errors" => [
                    "process_id" => [
                        $process_id . " is not found!"
                    ]
                ],
                "message" => $process_id . " is not found!"
            ], 422);
        }

        if ($process->manufacturing_order_process_status_id == 3) {
            return response([
                "errors" => [
                    "process_name" => [
                        $process->name . " is already completed!"
                    ]
                ],
                "message" => $process->name . " is already completed!"
            ], 422);
        }

        $latest = ManufacturingOrderProcessDuration::where('manufacturing_order_process_id', $process_id)
        ->orderByDesc('id')
        ->first();

        if ($status == 'START_TIME') {
            if (!$latest) {
                $process->update([
                    'manufacturing_order_process_status_id' => 2
                ]);
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 2,
                    'start_time' => now()
                ]);
            } elseif ($latest->end_time) {
                $process->update([
                    'manufacturing_order_process_status_id' => 2
                ]);
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 2,
                    'start_time' => now()
                ]);
            }
        }

        if ($status == 'PAUSE_TIME') {

            $process->update([
                'manufacturing_order_process_status_id' => 4
            ]);
            ManufacturingOrderProcessDuration::where('id', $latest->id)
            ->update([
                'manufacturing_order_process_status_id' => 4,
                'end_time' => now(),
                'remarks' => $remarks
            ]);
        }

        if ($status == 'END_TIME') {

            if ($process->manufacturing_order_process_status_id == 4) {
                $process->update([
                    'manufacturing_order_process_status_id' => 3
                ]);
                ManufacturingOrderProcessDuration::create([
                    'manufacturing_order_process_id' => $process_id,
                    'manufacturing_order_process_status_id' => 3,
                    'start_time' => now(),
                    'end_time' => now()
                ]);
            } else {
                $process->update([
                    'manufacturing_order_process_status_id' => 3
                ]);
                ManufacturingOrderProcessDuration::where('id', $latest->id)
                ->update([
                    'manufacturing_order_process_status_id' => 3,
                    'end_time' => now()
                ]);
            }
        }

        return ManufacturingOrderProcess::where('id', $process_id)
        ->with(['status', 'duration'])
        ->first();
    }

    public function view_sub_process(Request $request)
    {

        $process_id = $request->input('process_id');

        return ManufacturingOrderProcess::where('id', $process_id)
        ->with(['status', 'sub_process', 'duration'])
        ->first();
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
    public function update(Request $request, ManufacturingOrderProcess $manufacturingOrderProcess)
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
