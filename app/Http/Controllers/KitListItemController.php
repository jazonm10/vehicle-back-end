<?php

namespace App\Http\Controllers;

use App\Models\KitList;
use App\Models\KitListItem;
use App\Models\KitListItemLog;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class KitListItemController extends Controller implements HasMiddleware
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show', 'store', 'scan', 'scan_bulk'])
        ];
    }
    /**
     * Get all kit list item
     *
     * @OA\Get(
     *     path="/api/kit-list-item",
     *     summary="",
     *     tags={"Kit List Item"},
     *     @OA\Parameter(
     *         name="mo_id",
     *         in="query",
     *         required=false,
     *         description="The mo_id of the kit item list",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="ipn",
     *         in="query",
     *         required=false,
     *         description="The ipn of the kit item list",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="kit-list-id",
     *         in="query",
     *         required=false,
     *         description="The kit list id to get kit item list",
     *         @OA\Schema(type="number")
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index(Request $request)
    {

        $relation = [];


        $filter = $request->input('filter');

        $mo_id = $request->input('mo_id');
        $ipn = $request->input('ipn');

        $kit_list_id = $request->input('kit-list-id');

        $track = $request->input('track');

        $respond = KitListItem::where(function ($query) use ($filter) {
            $query->where('mo_id', 'like', '%'.$filter.'%')
            ->orWhere('ipn', 'like', '%'.$filter.'%')
            ->orWhere('description', 'like', '%'.$filter.'%')
            ->orWhere('type', 'like', '%'.$filter.'%');
        });

        if ($track) {
            $respond->where('track', $track);
        }

        if ($kit_list_id) {
            $respond->where('kit_list_id', $kit_list_id);
        }

        if ($mo_id) {
            $respond->where('mo_id', $mo_id);
        }

        if ($ipn) {
            $respond->where('ipn', $ipn);
        }

        return $respond->with(['serial', 'status'])->paginate($request->input('per_row'));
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
     * Get a specific kit list
     *
     * @OA\Get(
     *     path="/api/kit-list-item/{id}",
     *     summary="",
     *     tags={"Kit List Item"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Kit List Item Found"),
     * )
     */
    public function show($id)
    {
        $result = KitListItem::with(['serial', 'status', 'history'])->find($id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        return response()->json($result, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KitListItem $kitListItem)
    {
        //
    }

    /**
     * Update a kit list item
     *
     * @OA\Put(
     *     path="/api/kit-list-item/{id}",
     *     summary="",
     *     tags={"Kit List Item"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="kit_quatity", type="string", example="0"),
     *             @OA\Property(property="received_quantity", type="string", example="0"),
     *             @OA\Property(property="used_quantity", type="string", example="0"),
     *             @OA\Property(property="reject_quantity", type="string", example="0")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Kit List Item Updated"),
     * )
     */
    public function update(Request $request, KitListItem $kitListItem)
    {
        // return $kitListItem;
        $result = KitListItem::find($kitListItem->id);
        $result->update($request->all());
        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    // public function scan(Request $request, KitListItem $kitListItem)
    // {

    //     $kit_list = KitListItem::find($kitListItem->id);

    //     if ($kit_list->pick_quantity > 0) {
    //         $kit_list->update([
    //             'wip_quantity' => $kit_list->wip_quantity + 1,
    //             'pick_quantity' => $kit_list->pick_quantity - 1
    //         ]);
    //     } else {
    //         return response([
    //             "errors" => [
    //                 "pick_quantity" => [
    //                     "pick_quantity already zero"
    //                 ]
    //             ],
    //             "message" => 'Out of order!'
    //         ], 422);
    //     }

    //     if ($kit_list) {
    //         return response($kit_list, 201);
    //     } else {
    //         return response('Their seems to be a problem, with the request.', 500);
    //     }
    // }

    public function scan_bulk(Request $request)
    {
        $kit_list_id = $request->input('kit_list_id');

        if ($kit_list_id) {
            $kitListResponse = KitList::find($request->input('kit_list_id'));
            $kitListResponse->update([
                'kit_list_status_id' => $request->input('kit_list_status_id')
            ]);

            return $kitListResponse;
        }

        // $kit_list_items = $request->input('kit_list_items');

        // if ($kit_list_items) {

        //     $kit_list_id = $request->input('kit_list_id');

        //     if ($kit_list_id) {
        //         $kitListResponse = KitList::find($request->input('kit_list_id'));
        //         $kitListResponse->update([
        //             'kit_list_status_id' => $request->input('kit_list_status_id')
        //         ]);
        //     }

        //     if (!empty($kit_list_items)) {
        //         foreach ($kit_list_items as $key=>$value) {
        //             $id = $value['id'];
        //             if ($id) {
        //                 $kitListItemResponse = KitListItem::find($id);
        //                 $kitListItemResponse->update($value);
        //             }

        //             if (isset($value['kit_list_item_status_id'])) {
        //                 KitListItemLog::create([
        //                     'kit_list_item_id' => $value['id'],
        //                     'kit_list_item_status_id' => $value['kit_list_item_status_id'],
        //                     'remarks' => $value['comment'],
        //                     'job' => '[]',
        //                     'manage_user' => 1
        //                 ]);
        //             }
        //         }
        //     }
        // }

        // if ($kit_list_items) {
        //     return response($kit_list_items, 201);
        // } else {
        //     return response('Their seems to be a problem, with the request.', 500);
        // }
    }

    public function scan(Request $request)
    {
        $relation = [];

        $filter = $request->input('filter');

        $with_status = $request->input('with_status');

        if ($with_status) {
            $relation[] = 'status';
        }

        $respond = KitListItem::query();

        $mo_id = $request->input('mo_id');
        if ($mo_id) {
            $respond->where('mo_id', $mo_id);
        }

        if (!empty($relation)) {
            $respond->with($relation);
        }
        $respond = $respond->get();
        return response()->json($respond, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KitListItem $kitListItem)
    {
        //
    }
}
