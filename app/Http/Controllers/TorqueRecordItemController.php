<?php

namespace App\Http\Controllers;

use App\Models\TorqueRecordItem;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class TorqueRecordItemController extends Controller
{
    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: [])
        ];
    }
    /**
     * Get all torque tools
     * 
     * @OA\Get(
     *     path="/api/torque-tools-record-item",
     *     summary="",
     *     tags={"Torque Tools Record Item"},
     *     @OA\Parameter(
     *         name="filter",
     *         in="query",
     *         required=false,
     *         description="Search name of the torque tools record item",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="torque_record_id",
     *         in="query",
     *         required=false,
     *         description="Search torque_record_id of the torque tools record item",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="filter_date",
     *         in="query",
     *         required=false,
     *         description="Filter by date",
     *         @OA\Schema(type="string"),
     *         example="2025-05-01",
     *         @OA\Schema(
     *             type="string",
     *             format="date"
     *         )
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index(Request $request)
    {

        $filter = $request->input('filter');
        $filter_date = $request->input('filter_date');
        $torque_record_id = $request->input('torque_record_id');

        $respond = TorqueRecordItem::query();

        $respond->whereHas('torque_record', function ($query) use ($filter) {
            $query->where('torque_name', 'like', '%'.$filter.'%');
        });

        if ($torque_record_id) {
            $respond->whereDate('torque_record_id', $torque_record_id);
        }

        if ($filter_date) {
            $respond->whereDate('created_at', $filter_date);
        }

        return $respond->with(['torque_record'])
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
     * @OA\Post(
     *     path="/api/torque-tools-record-item",
     *     summary="Create a torque tool record item",
     *     tags={"Torque Tools Record Item"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"torque_record_id", "min", "max", "value"},
     *             @OA\Property(property="torque_record_id", type="string"),
     *             @OA\Property(property="min", type="decimal", example="2"),
     *             @OA\Property(property="max", type="decimal", example="2.2"),
     *             @OA\Property(property="value", type="decimal", example="2.1")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Product template successfully",
     *         @OA\JsonContent(
     *             required={"torque_record_id", "min", "max", "value"},
     *             @OA\Property(property="torque_record_id", type="string"),
     *             @OA\Property(property="min", type="decimal", example="2"),
     *             @OA\Property(property="max", type="decimal", example="2.2"),
     *             @OA\Property(property="value", type="decimal", example="2.1")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function store(Request $request)
    {
        $result = new TorqueRecordItem($request->all());
        $result->save();
        
        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Get a specific torque tools record list
     * 
     * @OA\Get(
     *     path="/api/torque-tools-record-item/{id}",
     *     summary="",
     *     tags={"Torque Tools Record Item"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Torque Tools Record Item found"),
     * )
     */
    public function show($id)
    {
        $result = TorqueRecordItem::find($id);
        
        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }
        return response()->json($result, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TorqueRecordItem $torqueRecordItem)
    {
        //
    }

    /**
     * @OA\Put(
     *     path="/api/torque-tools-record-item/{id}",
     *     summary="Torque Tools Record Item",
     *     description="Updates torque tools details by ID.",
     *     tags={"Torque Tools Record Item"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Torque Tools Record Item ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"torque_record_id", "min", "max", "value"},
     *             @OA\Property(property="torque_record_id", type="string"),
     *             @OA\Property(property="min", type="decimal", example="2"),
     *             @OA\Property(property="max", type="decimal", example="2.2"),
     *             @OA\Property(property="value", type="decimal", example="2.1")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Torque Tools updated successfully",
     *         @OA\JsonContent(
     *             required={"torque_record_id", "min", "max", "value"},
     *             @OA\Property(property="torque_record_id", type="string"),
     *             @OA\Property(property="min", type="decimal", example="2"),
     *             @OA\Property(property="max", type="decimal", example="2.2"),
     *             @OA\Property(property="value", type="decimal", example="2.1")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Torque Tools not found"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function update(Request $request, TorqueRecordItem $torqueRecordItem)
    {
        $result = TorqueRecordItem::find($torqueRecordItem->id);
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
    public function destroy(TorqueRecordItem $torqueRecordItem)
    {
        //
    }
}
