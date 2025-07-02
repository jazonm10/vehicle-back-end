<?php

namespace App\Http\Controllers;

use App\Models\TorqueTool;
use App\Models\TorqueRecord;
use App\Models\TorqueRecordItem;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;
use Carbon\Carbon;

use Illuminate\Support\Facades\DB;

class TorqueRecordController extends Controller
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
     *     path="/api/torque-tools-record",
     *     summary="",
     *     tags={"Torque Tools Record"},
     *     @OA\Parameter(
     *         name="filter",
     *         in="query",
     *         required=false,
     *         description="Search name of the torque tools record",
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

        $respond = TorqueRecord::where('torque_name', 'like', '%'.$filter.'%');
        if ($filter_date) {
            $respond->whereDate('created_at', $filter_date);
        }
        return $respond->with(['items', 'torque_tool'])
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
        
    }

    /**
     * @OA\Post(
     *     path="/api/scan-torque",
     *     summary="Scan a torque tool",
     *     tags={"Torque Tools Record"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "value"},
     *             @OA\Property(property="name", type="string", example="Torque Name"),
     *             @OA\Property(property="value", type="array", @OA\Items(type="string"), example={"1.5", "2.2", "2.0"})
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Scan Torque successfully"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function scan(Request $request)
    {
        // $fields = $request->validate([
        //     'name' => 'required:max:255',
        //     'value' => 'required|array',
        //     'value.*' => 'required|numeric'
        // ]);

        $rules = [
            'name' => 'required|string|max:255',
        ];

        $name = $request->input('name');
        $value = $request->input('value');
        $remarks = $request->input('remarks');

        $torque_tools = TorqueTool::where('name', $name)
        ->first();

        if (!$torque_tools) {
            return response()->json(['message' => 'Torque tools not found'], 422);
        }

        if (!empty($value)) {
            $rules['value'] = 'array';
            $rules['value.*'] = 'required|numeric|min:1';
        }

        $fields = $request->validate($rules);

        if ($value) {
            $torque_records_exist = DB::table('torque_records')
            ->where('torque_id', $torque_tools->id)
            ->whereDate('created_at', Carbon::today())
            ->orderByDesc('id')
            ->first();

            $numbers = $value;
            $average = array_sum($numbers) / count($numbers);

            if (!$torque_records_exist) {
                $torque_records = new TorqueRecord([
                    'torque_id' => $torque_tools->id,
                    'torque_name' => $torque_tools->name,
                    'min' => $torque_tools->min,
                    'max' => $torque_tools->max
                ]);
                $torque_records->save();
                TorqueRecordItem::create([
                    'torque_record_id' => $torque_records->id,
                    'min' => $torque_tools->min,
                    'max' => $torque_tools->max,
                    'value' => json_encode($value),
                    'remarks' => $remarks
                ]);
                return TorqueRecord::where('torque_records.id', $torque_records->id)
                ->with(['torque_tool', 'items'])->get();
            } else {
                TorqueRecordItem::create([
                    'torque_record_id' => $torque_records_exist->id,
                    'min' => $torque_tools->min,
                    'max' => $torque_tools->max,
                    'value' => json_encode($value),
                    'remarks' => $remarks
                ]);
                return TorqueRecord::where('torque_records.id', $torque_records_exist->id)
                ->with(['torque_tool', 'items'])->get();
            }
        } else {
            return $torque_tools;
        }

        
        
        if ($torque_tools) {
            return response($torque_tools, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    
    /**
     * Get a specific torque tools record list
     * 
     * @OA\Get(
     *     path="/api/torque-tools-record/{id}",
     *     summary="",
     *     tags={"Torque Tools Record"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Torque Tools Record found"),
     * )
     */
    public function show($id)
    {
        $result = TorqueRecord::with(['items', 'torque_tool'])->find($id);
        
        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }
        return response()->json($result, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TorqueRecord $torqueRecord)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TorqueRecord $torqueRecord)
    {
        $result = TorqueRecord::find($torqueRecord->id);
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
    public function destroy(TorqueRecord $torqueRecord)
    {
        //
    }
}
