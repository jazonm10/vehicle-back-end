<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrder;
use App\Models\Product;
use Illuminate\Http\Request;

class ManufacturingOrderController extends Controller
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
        $mo_id = $request->input('mo_id');

        $product = Product::where('mo_id', $mo_id)
        ->with(['segment' => function ($query) {
            $query->with(['station' => function ($query) {
                $query->with(['process']);
            }]);
        }])
        ->first();
        if (!$product) {
            return [
                'message' => 'mo id not found!'
            ]; 
        }
        $manufacture_order = ManufacturingOrder::create([
            'manufacturing_order_status_id' => 1,
            'product_id' => $product->id,
            'mo_id' => $product->mo_id,
            'bom_item' => $product->bom_item,
            'bom_revision_number' => $product->bom_revision_number,
        ]);

        $segment = $product->segment;

        foreach ($segment as $segment_key=>$segment_value) {
            $segment = ManufacturingOrderSegment::create([
                'manufacturing_order_id' => $manufacture_order->id,
                'manufacturing_order_segment_status_id' => 1,
                'name' => $segment_value['name']
            ]);
            $station = $segment_value['station'];
            foreach ($station as $station_key=>$station_value) {

                $ref_code = ManufacturingOrderStation::whereYear('created_at', Carbon::now())
                ->where('is_serial', 1)
                ->orderBy('id', 'desc')
                ->first();

                $count = 1;
                if ($ref_code->isEmpty()) {
                    $count = 1;
                } else {
                    $count = $ref_code->product_ref_count + 1;
                }

                $date = Carbon::now();
                $product_code = '';
                $product_ref_code = '';
                
                $is_serial = $station_value['is_serial']
                if ($is_serial) {
                    $product_code = $station_value['product_code'];
                    $product_ref_code = $product_code . $date->format('y') . chr(64, $date->format('n')).sprintf("%04s", $count);
                }

                $station = ManufacturingOrderStation::create([
                    'manufacturing_order_id' => $segment->id,
                    'manufacturing_order_segment_status_id' => 1,
                    'name' => $station_value['name'],
                    'product_ref_code' => $product_code,
                    'product_ref_count' => $count, // 1
                    'is_serial' => $station_value['is_serial'],
                    'serial_number' => $product_ref_code
                ]);

                $process = $station_value['process'];
                foreach ($process as $process_key=>$process_value) {
                    $station = ManufacturingOrderProcess::create([
                        'manufacturing_order_station_id' => $station->id,
                        'manufacturing_order_process_status_id' => 1,
                        'name' => $process_value['name'],
                        'ipn_number' => $process_value['ipn_number'],
                        'serial_quantity' => $process_value['serial_quantity']
                    ]);
                }
                
            }
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrder $manufacturingOrder)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrder $manufacturingOrder)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ManufacturingOrder $manufacturingOrder)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrder $manufacturingOrder)
    {
        //
    }
}
