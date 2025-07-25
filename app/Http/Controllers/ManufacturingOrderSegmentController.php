<?php

namespace App\Http\Controllers;

use App\Models\ManufacturingOrderSegment;

use Illuminate\Http\Request;

class ManufacturingOrderSegmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $manufacturing_order_id = $request->input('manufacturing_order_id');
        $order_by = $request->input('order_by');

        $respond = ManufacturingOrderSegment::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        if ($id) {
            $respond->where('id', $id);
        }

        if ($manufacturing_order_id) {
            $respond->where('manufacturing_order_id', $manufacturing_order_id);
        }


        if ($order_by) {
            return $respond->with(['station'])
            ->orderBy($order_by, 'asc')
            ->get();
        } else {
            return $respond->with(['station'])
            ->orderBy('id', 'asc')
            ->get();
        }
    }

    public function view_segment(Request $request)
    {
        $filter = $request->input('filter');
        $id = $request->input('id');
        $manufacturing_order_id = $request->input('manufacturing_order_id');
        $order_by = $request->input('order_by');

        $respond = ManufacturingOrderSegment::where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });

        $respond->where('sequence_number', '!=', 1);

        if ($id) {
            $respond->where('id', $id);
        }

        if ($manufacturing_order_id) {
            $respond->where('manufacturing_order_id', $manufacturing_order_id);
        }

        return $respond->with(['station', 'status'])
        ->withCount([
            'station',
            'station as station_pending' => function ($query) {
                $query->where('manufacturing_order_station_status_id', 1);
            },
            'station as station_abi' => function ($query) {
                $query->where('manufacturing_order_station_status_id', 2);
            },
            'station as station_done' => function ($query) {
                $query->where('manufacturing_order_station_status_id', 3);
            }
        ])
        ->get();


        foreach ($posts as $index => $post) {
            $station_count = 0;
            $station_pending = 0;
            $station_done = 0;

            foreach ($post['segment_for_count'] as $segment_for_count) {
                $station_count += $segment_for_count['station_count'];
                $station_pending += $segment_for_count['station_pending'];
                $station_done += $segment_for_count['station_done'];
            }
            $posts[$index]['station_count'] = $station_count;
            $posts[$index]['station_pending'] = $station_pending;
            $posts[$index]['station_done'] = $station_done;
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
    public function store(StoreManufacturingOrderSegmentRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ManufacturingOrderSegment $manufacturingOrderSegment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ManufacturingOrderSegment $manufacturingOrderSegment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateManufacturingOrderSegmentRequest $request, ManufacturingOrderSegment $manufacturingOrderSegment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ManufacturingOrderSegment $manufacturingOrderSegment)
    {
        //
    }
}
