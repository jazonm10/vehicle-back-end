<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderHeader;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Support\Facades\DB;

class ManufacturingOrderHeaderController extends Controller implements HasMiddleware
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'clean'])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $filter = $request->input('filter');

        $result = ManufacturingOrderHeader::query();
        // $result->whereNotIn('id', [1]);
        $result->where(function ($query) use ($filter) {
            $query->where('ref_number', 'like', '%'.$filter.'%');
            $query->orWhere('product_name', 'like', '%'.$filter.'%');
            $query->orWhere('mo_id', 'like', '%'.$filter.'%');
        });

        $posts = $result->with(['manufacturing_order', 'status'])
        ->withCount([
            'manufacturing_order',
            'manufacturing_order as manufacturing_order_pending' => function ($query) {
                $query->where('manufacturing_order_status_id', 1);
            },
            'manufacturing_order as manufacturing_order_done' => function ($query) {
                $query->where('manufacturing_order_status_id', 2);
            }
        ])
        ->paginate($request->input('per_row'));

        foreach ($posts as $index => $post) {
            $segment_count = 0;
            $segment_pending = 0;
            $segment_done = 0;

            // $station_count = 0;
            // $station_pending = 0;
            // $station_done = 0;

            foreach ($post['manufacturing_order'] as $manufacturing_order) {
                $segment_count += $manufacturing_order['segment_count'];
                $segment_pending += $manufacturing_order['segment_pending'];
                $segment_done += $manufacturing_order['segment_done'];


                // foreach ($manufacturing_order['segment_for_count'] as $segment_for_count) {
                //     $station_count += $segment_for_count['station_count'];
                //     $station_pending += $segment_for_count['station_pending'];
                //     $station_done += $segment_for_count['station_done'];
                // }
            }
            $posts[$index]['segment_count'] = $segment_count;
            $posts[$index]['segment_pending'] = $segment_pending;
            $posts[$index]['segment_done'] = $segment_done;

            // $posts[$index]['station_count'] = $station_count;
            // $posts[$index]['station_pending'] = $station_pending;
            // $posts[$index]['station_done'] = $station_done;
        }

        return $posts;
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
    public function store(StoreManufacturingOrderHeaderRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderHeader $manufacturingOrderHeader)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderHeader $manufacturingOrderHeader)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateManufacturingOrderHeaderRequest $request, ManufacturingOrderHeader $manufacturingOrderHeader)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderHeader $manufacturingOrderHeader)
    {
        //
    }
}
