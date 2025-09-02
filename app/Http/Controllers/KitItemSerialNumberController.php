<?php

namespace App\Http\Controllers;

use App\Models\KitListItem;
use App\Models\KitItemSerialNumber;
use App\Models\KitItemSerialNumberLog;

use App\Models\KitListReceivedItem;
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
     * Get all kit list item
     *
     * @OA\Get(
     *     path="/api/kit-list-item-serial",
     *     summary="",
     *     tags={"Kit List Item Serial"},
     *     @OA\Parameter(
     *         name="kit-list-item-id",
     *         in="query",
     *         required=false,
     *         description="The kit list item id to get kit item serial number list",
     *         @OA\Schema(type="number")
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');

        $kit_list_item_id = $request->input('kit-list-item-id');

        $respond = KitItemSerialNumber::where(function ($query) use ($filter) {
            $query->where('kit_list_part_serial_number', 'like', '%'.$filter.'%');
        });

        if ($kit_list_item_id) {
            $respond->where('kit_list_item_id', $kit_list_item_id);
        }

        return $respond->with(['kit_list_item', 'status', 'history'])
        ->paginate($request->input('per_row'));
    }

    /**
     * View Serial List By mo_id, ipn, kit_list_item_id
     *
     * @OA\Get(
     *     path="/api/serial/view-serial",
     *     summary="",
     *     tags={"Kit List Item Serial"},
     *     @OA\Parameter(
     *         name="mo_id",
     *         in="path",
     *         required=false,
     *         description="The mo_id of the kit list",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="ipn",
     *         in="path",
     *         required=false,
     *         description="The ipn of the kit item list",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Parameter(
     *         name="kit_list_item_id",
     *         in="path",
     *         required=false,
     *         description="The kit_list_item_id of the kit item list",
     *         @OA\Schema(type="string")
     *     ),
     *     @OA\Response(response=201, description="Successful operation"),
     * )
     */
    public function view_serial(Request $request)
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
            // $query->select('ipn', 'mo_id');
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
     * Get a specific kit list item serial
     *
     * @OA\Get(
     *     path="/api/kit-list-item-serial/{id}",
     *     summary="",
     *     tags={"Kit List Item Serial"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Kit List Item Serial Found"),
     * )
     */
    public function show($id)
    {
        $result = KitItemSerialNumber::with(['kit_list_item', 'status', 'history'])->find($id);
        if (!$result) {
            return response()->json(['message' => 'Data not found'], 404);
        }

        return response()->json($result, 200);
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

    /**
     * Create Serial
     *
     * @OA\Post(
     *     path="/api/serial/save-serial",
     *     summary="add serial",
     *     tags={"Kit List Item Serial"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                  property="kit_list_item_serial",
     *                  type="array",
     *                   @OA\Items(
     *                     @OA\Property(property="kit_list_item_id", type="number",),
     *                     @OA\Property(property="kit_list_part_serial_number", type="string")
     *                   )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Serial created"),
     * )
     */
    public function save_serial(Request $request)
    {
        $kit_list_item_serial = $request->input('kit_list_item_serial');
        $kit_list_item_id = $request->input('kit_list_item_id');
        $kit_list_item_status_id = $request->input('kit_list_item_status_id');
        $short_quantity = $request->input('short_quantity');
        $kit_quantity = $request->input('kit_quantity');
        $comment = $request->input('comment');

        // $exist = $this->validate_serial($kit_list_item_serial);
        // if (!empty($exist)) {
        //     return response($exist, 422);
        // }

        $kit_list_item = KitListItem::find($kit_list_item_id);
        $kit_list_item->update([
            'kit_list_item_status_id' => $kit_list_item_status_id,
            'short_quantity' => $short_quantity,
            'kitted' => $kit_quantity,
            'comment' => $comment
        ]);

        $kit_list_received_item = KitListReceivedItem::where('kit_list_item_id', $kit_list_item_id)->first();
        $kit_list_received_item->update([
            'actual_quantity' => $kit_quantity
        ]);

        if (!empty($kit_list_item_serial)) {
            foreach ($kit_list_item_serial as $key=>$value) {

                $serial = KitItemSerialNumber::where('kit_list_item_id', $value['kit_list_item_id'])
                ->where('kit_list_part_serial_number', $value['kit_list_part_serial_number'])
                ->first();

                if (!$serial) {
                    $kit_list_item_serial_number = KitItemSerialNumber::create([
                        'kit_list_item_id' => $value['kit_list_item_id'],
                        'kit_list_part_serial_number' => $value['kit_list_part_serial_number'],
                        'kit_list_item_serial_number_status_id' => 1,
                        'is_scan' => 0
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
        }

        if ($kit_list_item_serial) {
            return response($kit_list_item_serial, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function validate_serial($kit_list_item_serial)
    {
        $exist = [];
        if (!empty($kit_list_item_serial)) {
            foreach ($kit_list_item_serial as $key=>$value) {
                $kit_list_item_serial = KitItemSerialNumber::where('kit_list_part_serial_number', $value['kit_list_part_serial_number'])->first();
                if ($kit_list_item_serial) {
                    $exist[] = [
                        "errors" => [
                        "kit_list_part_serial_number" => [
                                $kit_list_item_serial['kit_list_part_serial_number'] . " already exist"
                            ]
                        ],
                        "message" => 'Serial already exist'
                    ];
                }
            }
            return $exist;
        }
        return $exist;
    }

    /**
     * Update Serial
     *
     * @OA\Post(
     *     path="/api/serial/scan-serial",
     *     summary="scan serial and update",
     *     tags={"Kit List Item Serial"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(
     *                  property="kit_list_item_serial",
     *                  type="array",
     *                   @OA\Items(
     *                     @OA\Property(property="id", type="number",),
     *                     @OA\Property(property="is_scan", type="number", example=1)
     *                   )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Serial created"),
     * )
     */
    public function scan_serial(Request $request)
    {
        $kit_list_item_serial = $request->input('kit_list_item_serial');

        if (!empty($kit_list_item_serial)) {
            foreach ($kit_list_item_serial as $key=>$value) {

                $kit_list_item_serial_number = KitItemSerialNumber::find($value['id']);
                $kit_list_item_serial_number->update([
                    'is_scan' => $value['is_scan'] ?? 0
                ]);

                KitItemSerialNumberLog::create([
                    'kit_list_item_serial_number_id' => $kit_list_item_serial_number->id,
                    'kit_list_item_serial_number_status_id' => 2,
                    'remarks' => 'Scan',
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
