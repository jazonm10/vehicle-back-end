<?php

namespace App\Http\Controllers;

use App\Models\KitItemSerialNumber;
use App\Models\KitItemSerialNumberLog;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class KitItemSerialNumberController extends Controller
{
    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show', 'store', 'save_serial'])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $relation = [];


        // $filter = $request->input('filter');

        // $mo_id = $request->input('mo_id');
        // $ipn = $request->input('ipn');

        // $respond = KitItemSerialNumber::where(function ($query) use ($filter) {
        //     $query->where('mo_id', 'like', '%'.$filter.'%')
        //     ->orWhere('ipn', 'like', '%'.$filter.'%')
        //     ->orWhere('description', 'like', '%'.$filter.'%')
        //     ->orWhere('type', 'like', '%'.$filter.'%');
        // });

        // if ($mo_id) {
        //     $respond->where('mo_id', $mo_id);
        // }

        // if ($ipn) {
        //     $respond->where('ipn', $ipn);
        // }

        // return $respond->with(['serial', 'status'])->paginate($request->input('per_row'));
    }

    public function view(Request $request)
    {
        $mo_id = $request->input('mo_id');
        $ipn = $request->input('ipn');
        $kit_list_item_id = $request->input('kit_list_item_id');

        $response = KitItemSerialNumber::whereHas('kit_list_item', function ($query) use ($ipn, $mo_id) {
            if ($mo_id) {
                $query->where('mo_d', '=', $mo_id);
            }
            if ($ipn) {
                $query->where('ipn', '=', $ipn);
            }
        });
        
        if ($kit_list_item_id) {
            $response->where('kit_list_item_id', '=', $kit_list_item_id);
        }

        return $response->with(['kit_list_item' => function ($query) {
            $query->select('ipn', 'mo_id');
        }])
        ->get();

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
    public function show(KitItemSerialNumber $kitItemSerialNumber)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KitItemSerialNumber $kitItemSerialNumber)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KitItemSerialNumber $kitItemSerialNumber)
    {
        //
    }

    public function save_serial(Request $request)
    {
        $kit_list_item_serial = $request->input('kit_list_item_serial');

        if (!empty($kit_list_item_serial)) {
            foreach ($kit_list_item_serial as $key=>$value) {
                $kit_list_item_serial_number = KitItemSerialNumber::create([
                    'kit_list_item_id' => $value['kit_list_item_id'],
                    'kit_list_part_serial_number' => $value['kit_list_part_serial_number'],
                    'kit_list_item_serial_number_status_id' => 1,
                    'kit_list_item_serial_number_status_id' => 1,
                    'is_scan' => 1
                ]);

                KitItemSerialNumberLog::create([
                    'kit_list_item_serial_number_id' => $kit_list_item_serial_number->id,
                    'kit_list_item_serial_number_status_id' => 1,
                    'remarks' => '',
                    'job' => '[]',
                    'manage_user' => 1
                ]);
            }
        }

        if ($kit_list_item_serial) {
            return response($kit_list_item_serial, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KitItemSerialNumber $kitItemSerialNumber)
    {
        //
    }
}
