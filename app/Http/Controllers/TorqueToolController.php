<?php

namespace App\Http\Controllers;

use App\Models\TorqueTool;
use App\Models\TorqueRecord;
use App\Models\TorqueRecordItem;
use App\Models\TorqueLog;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;


class TorqueToolController extends Controller
{

    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['clean'])
        ];
    }

    /**
     * Get all torque tools
     *
     * @OA\Get(
     *     path="/api/torque-tools",
     *     summary="",
     *     tags={"Torque Tools"},
     *     @OA\Parameter(
     *         name="filter",
     *         in="query",
     *         required=false,
     *         description="Search name of the torque tools",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index(Request $request)
    {

        $filter = $request->input('filter');
        $respond = TorqueTool::where('name', 'like', '%'.$filter.'%');

        $name = $request->input('name');

        if ($name) {
            $respond->where('name', $name);
        }

        return $respond->paginate($request->input('per_row'));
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
     *     path="/api/torque-tools",
     *     summary="Create a torque tool",
     *     description="Creates a user and returns the user data.",
     *     tags={"Torque Tools"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "min", "max"},
     *             @OA\Property(property="name", type="string", example="BTCPC21-Pr-PT007"),
     *             @OA\Property(property="min", type="decimal", example="2"),
     *             @OA\Property(property="max", type="decimal", example="2.2")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Product template successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="BTCPC21-Pr-PT007"),
     *             @OA\Property(property="min", type="decimal", example="2"),
     *             @OA\Property(property="max", type="decimal", example="2.2")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function store(Request  $request)
    {
        $fields = $request->validate([
            'name' => 'required|unique:torque_tools|max:255',
            'min' => 'required',
            'max' => 'required'
        ]);

        $result = new TorqueTool($request->all());
        $result->save();

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function clean()
    {
        TorqueTool::truncate();
        TorqueRecord::truncate();
        TorqueRecordItem::truncate();
        TorqueLog::truncate();
    }

    /**
     * Get a specific torque tools list
     *
     * @OA\Get(
     *     path="/api/torque-tools/{id}",
     *     summary="",
     *     tags={"Torque Tools"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Torque Tools found"),
     * )
     */
    public function show(TorqueTool $torqueTool)
    {
        $result = TorqueTool::find($torqueTool->id);

        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }
        return response()->json($result, 200);
    }
    public function edit(TorqueTool $torqueTool)
    {
        //
    }



    /**
     * @OA\Put(
     *     path="/api/torque-tools/{id}",
     *     summary="Update an existing torque tools",
     *     description="Updates torque tools details by ID.",
     *     tags={"Torque Tools"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Torque Tools ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"bom_item", "description", "bom_revision_number"},
     *             @OA\Property(property="name", type="string", example="BTCPC21-Pr-PT007"),
     *             @OA\Property(property="min", type="decimal", example="2"),
     *             @OA\Property(property="max", type="decimal", example="2.2")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Torque Tools updated successfully",
     *         @OA\JsonContent(
     *             required={"bom_item", "description", "bom_revision_number"},
     *             @OA\Property(property="name", type="string", example="BTCPC21-Pr-PT007"),
     *             @OA\Property(property="min", type="decimal", example="2"),
     *             @OA\Property(property="max", type="decimal", example="2.2")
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
    public function update(Request $request, TorqueTool $torqueTool)
    {
        $result = TorqueTool::find($torqueTool->id);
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
    public function destroy(TorqueTool $torqueTool)
    {
        //
    }
}
