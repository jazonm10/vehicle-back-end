<?php

namespace App\Http\Controllers;

use App\Models\KitListReceived;
use App\Models\KitListReceivedItem;
use Illuminate\Http\Request;

class KitListReceivedController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');

        $respond = KitListReceived::whereHas('kitList', function ($query) use ($filter)  {
            $query->where('mo_id', 'like', '%'. $filter .'%')
            ->orWhere('bom_item', 'like', '%'.$filter.'%')
            ->orWhere('bom_revision_number', 'like', '%'.$filter.'%');
        });

        return $respond->with(['kitList', 'status'])
        ->paginate($request->input('per_row'));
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
    public function show(KitListReceived $kitListReceived)
    {
        //
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KitListReceived $kitListReceived)
    {
        //
    }

    public function process(Request $request)
    {
        $status = $request->input('kit_list_received_status_id');

        $kitListReceived = KitListReceived::find($request->input('id'));
        if ($status) {
            if ($status == 2) {
                $kitListReceived->update([
                    'kit_list_received_status_id' => $request->input('kit_list_received_status_id'),
                    'received_date' => now(),
                    'received_by' => 1 // auth()->user()->id
                ]);
                // return $kitListReceived;
                return [
                    'message' => 'success'
                ];
            }
            $kitListReceived->update([
                'kit_list_received_status_id' => $request->input('kit_list_received_status_id')
            ]);
            // return $kitListReceived;
            return [
                'message' => 'success'
            ];
        }
    }

    public function received(Request $request)
    {
        $items = $request->input('items');

        if (!empty($items)) {
            foreach ($items as $key=>$value) {
                $KitListReceivedItem = KitListReceivedItem::find($value['id']);
                $KitListReceivedItem->update([
                    'kit_list_received_item_status_id' => $value['kit_list_received_item_status_id'],
                    'short_quantity' => $value['short_quantity'],
                    'received_quantity' => $value['received_quantity'],
                    'comment' => $value['comment']
                ]);
            }
        } else {
            $id = $request->input('id');
            if (!$id) {
                return response([
                    "errors" => [
                        "kit_list_received_item_id" => [
                            "id not found!"
                        ]
                    ],
                    "message" => 'id not found!'
                ], 422);
            }
            $KitListReceivedItem = KitListReceivedItem::find($id);
            $KitListReceivedItem->update([
                'kit_list_received_item_status_id' => $request->input('kit_list_received_item_status_id'),
                'short_quantity' => $request->input('short_quantity'),
                'received_quantity' => $request->input('received_quantity'),
                'comment' => $request->input('comment')
            ]);
            return $KitListReceivedItem;
        }

        return [
            'message' => 'success'
        ];
    }

    public function scan(Request $request)
    {
        $mo_id = $request->input('mo_id');

        $respond = KitListReceived::whereHas('kitList', function ($query) use ($mo_id)  {
            $query->where('mo_id', $mo_id);
        });

        return $respond->with(['kitList', 'status', 'items'])
        ->get();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KitListReceived $kitListReceived)
    {
        $result = KitListReceived::find($kitListReceived->id);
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
    public function destroy(KitListReceived $kitListReceived)
    {
        //
    }
}
