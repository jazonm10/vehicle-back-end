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
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $filter = $request->input('filter');
        $respond = TorqueRecord::where('name', 'like', '%'.$filter.'%');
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
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required:max:255',
            'value' => 'required:max:255'
        ]);

        $name = $request->input('name');
        $value = $request->input('value');

        $torque_tools = DB::table('torque_tools')
        ->where('name', $name)
        ->first();

        if (!$torque_tools) {
            return response()->json(['message' => 'Torque tools not found'], 422);
        }

        if ($value) {

        $torque_records_exist = DB::table('torque_records')
        ->where('torque_id', $torque_tools->id)
        ->whereDate('created_at', Carbon::today())
        ->orderByDesc('id')
        ->first();

            if (!$torque_records_exist) {
                $torque_records = new TorqueRecord([
                    'torque_id' => $torque_tools->id,
                    'torque_name' => $torque_tools->name
                ]);
                $torque_records->save();
                TorqueRecordItem::create([
                    'torque_record_id' => $torque_records->id,
                    'min' => $torque_tools->min,
                    'max' => $torque_tools->max,
                    'value' => $value
                ]);
            } else {
                TorqueRecordItem::create([
                    'torque_record_id' => $torque_records_exist->id,
                    'min' => $torque_tools->min,
                    'max' => $torque_tools->max,
                    'value' => $value
                ]);
            }
        } else {
            return $torque_tools;
        }

        
        
        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function scan(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required:max:255'
        ]);

        $name = $request->input('name');
        $value = $request->input('value');

        $torque_tools = TorqueTool::where('name', $name)
        ->first();

        if (!$torque_tools) {
            return response()->json(['message' => 'Torque tools not found'], 422);
        }

        if ($value) {
            $torque_records_exist = DB::table('torque_records')
            ->where('torque_id', $torque_tools->id)
            ->whereDate('created_at', Carbon::today())
            ->orderByDesc('id')
            ->first();

            if (!$torque_records_exist) {
                $torque_records = new TorqueRecord([
                    'torque_id' => $torque_tools->id,
                    'torque_name' => $torque_tools->name
                ]);
                $torque_records->save();
                TorqueRecordItem::create([
                    'torque_record_id' => $torque_records->id,
                    'min' => $torque_tools->min,
                    'max' => $torque_tools->max,
                    'value' => $value
                ]);
                return TorqueRecord::where('torque_records.id', $torque_records->id)
                ->with(['torque_tool', 'items'])->get();
            } else {
                TorqueRecordItem::create([
                    'torque_record_id' => $torque_records_exist->id,
                    'min' => $torque_tools->min,
                    'max' => $torque_tools->max,
                    'value' => $value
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
     * Display the specified resource.
     */
    public function show(TorqueRecord $torqueRecord)
    {
        $result = TorqueRecord::find($torqueRecord->id);
        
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
