<?php

namespace App\Http\Controllers;

use App\Models\KitListReceivedItem;
use Illuminate\Http\Request;

class KitListReceivedItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');

        $received_id = $request->input('received_id');

        $respond = KitListReceivedItem::whereHas('kit_list_item', function ($query) use ($filter) {
            $query->where('mo_id', 'like', '%'.$filter.'%')
            ->orWhere('ipn', 'like', '%'.$filter.'%')
            ->orWhere('description', 'like', '%'.$filter.'%')
            ->orWhere('type', 'like', '%'.$filter.'%');
        });

        if ($received_id) {
            $respond->where('kit_list_received_id', $received_id);
        }

        return $respond->with(['status', 'kit_list_item'])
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
    public function show($id)
    {
        // $filter = $request->input('filter');

        // $respond = KitListReceivedItem::whereHas('kit_list_item', function ($query) use ($filter) {
        //     $query->where('mo_id', 'like', '%'.$filter.'%')
        //     ->orWhere('ipn', 'like', '%'.$filter.'%')
        //     ->orWhere('description', 'like', '%'.$filter.'%')
        //     ->orWhere('type', 'like', '%'.$filter.'%');
        // })
        // ->where('kit_list_received_id', $id);

        // return $respond->with(['status', 'kit_list_item'])
        // ->paginate($request->input('per_row'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KitListReceivedItem $kitListReceivedItem)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KitListReceivedItem $kitListReceivedItem)
    {
        $result = KitListReceivedItem::find($kitListReceivedItem->id);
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
    public function destroy(KitListReceivedItem $kitListReceivedItem)
    {
        //
    }
}
