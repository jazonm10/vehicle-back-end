<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderStation;
use App\Models\ManufacturingOrderStationDuration;
use App\Models\ManufacturingOrderSerial;
use Illuminate\Http\Request;

use Carbon\Carbon;

use Illuminate\Support\Facades\DB;
class ManufacturingOrderStationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
     * @OA\Post(
     *     path="/api/scan-serial",
     *     summary="Start time and return details",
     *     description="",
     *     tags={"Manufacture Order Segment Station"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"serial_number"},
     *             @OA\Property(property="serial_number", type="string", example="300KWG25E0006")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function scan(Request $request)
    {
        $serial_number = $request->input('serial_number');

        $now = Carbon::now();

        $exist = DB::table('manufacturing_order_stations')
        ->where('serial_number', $serial_number)
        ->orderByDesc('id')
        ->first();

        if (!$exist) {
            return [
                'message' => 'serial number not found!'
            ];
        } 


        $latest = DB::table('manufacturing_order_station_durations')
        ->where('serial_number', $serial_number)
        ->orderByDesc('id')
        ->first();

        if (!$latest) {
            // No record exists: insert start_time
            ManufacturingOrderStationDuration::create([
                'manufacturing_order_station_id' => $exist->id,
                'manufacturing_order_station_status_id' => 1,
                'serial_number' => $serial_number,
                'start_time' => $now
            ]);

            return ManufacturingOrderStation::where('serial_number', $serial_number)
            ->with(['process', 'duration'])
            ->get();
        } elseif ($latest && !$latest->end_time) {
            // Record exists with start_time only: update end_time
            // DB::table('manufacturing_order_station_durations')
            //     ->where('id', $latest->id)
            //     ->update([
            //         'end_time' => $now
            //     ]);
            return ManufacturingOrderStation::where('serial_number', $serial_number)
            ->with(['process', 'duration'])
            ->get();
        } else {
            // Record exists with both start and end time: insert new start_time
            ManufacturingOrderStationDuration::create([
                'manufacturing_order_station_id' => $exist->id,
                'manufacturing_order_station_status_id' => 1,
                'serial_number' => $serial_number,
                'start_time' => $now
            ]);

            return ManufacturingOrderStation::where('serial_number', $serial_number)
            ->with(['process', 'duration'])
            ->get();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderStation $manufacturingOrderStation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderStation $manufacturingOrderStation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManufacturingOrderStation $manufacturingOrderStation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderStation $manufacturingOrderStation)
    {
        //
    }
}
