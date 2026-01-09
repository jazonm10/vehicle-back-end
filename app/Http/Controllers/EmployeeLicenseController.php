<?php

namespace App\Http\Controllers;

use App\Models\EmployeeLicense;
use App\Models\EmployeeLicenseLog;

use Illuminate\Http\Request;

use Carbon\Carbon;

class EmployeeLicenseController extends Controller
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['clean'])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $respond = EmployeeLicense::whereHas('employee', function ($query) use ($filter) {
            $query->whereHas('user', function ($query) use ($filter) {
                $query->whereHas('profile', function ($query) use ($filter) {
                    $query->whereRaw("CONCAT(first_name, ' ', last_name) like '%" . $filter . "%'");
                });
                $query->orWhere('employee_id', 'like', '%'.$filter.'%');
                $query->orWhere('rfid_no', 'like', '%'.$filter.'%');
            });
            $query->orWhereHas('department', function ($query) use ($filter) {
                $query->where('name', 'like', '%'.$filter.'%');
            });
        });
        $respond->orWhere('license_no', 'like', '%'.$filter.'%');
        $respond->orWhere('product_name', 'like', '%'.$filter.'%');
        $respond->orWhereHas('license', function ($query) use ($filter) {
            $query->where('code', 'like', '%'.$filter.'%');
        });
        return $respond->with(['employee', 'product', 'license', 'logs'])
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
        $list = $request->license_list;

        foreach ($list as $item) {
            // $result = EmployeeLicense::find($item['id']);
            $result = EmployeeLicense::where('employee_id', $item['employee_id'])
            ->where('license_id', $item['license_id'])
            ->first();

            if ($result) {
                $result->update([
                    'is_active' => $item['is_active']
                ]);
            } else {
                $employeeLicense = new EmployeeLicense();
                $employeeLicense->employee_id = $item['employee_id'];
                $employeeLicense->license_id = $item['license_id'];
                $employeeLicense->is_active = $item['is_active'];
                $employeeLicense->save();
            }
        }
    }

    public function check_ref_number($request)
    {
        $result = EmployeeLicense::select('license_count')
        ->where('license_id', $request->license_id)
        ->where('license_code', $request->license_code)
        ->orderBy('id', 'desc')
        ->get();

        if ($result->isEmpty()) {
            return 1;
        } else {
            return $result[0]->license_count + 1;
        }
    }

    public function check_if_exist($request)
    {
        return EmployeeLicense::where('employee_id', $request->employee_id)
        ->where('license_id', $request->license_id)
        ->where('license_code', $request->license_code)
        ->where('product_id', $request->product_id)
        // ->whereDate('expiry_date', '>=', Carbon::now()->format('Y-m-d'))
        ->orderBy('id', 'desc')
        ->first();
    }

    public function check_if_expired($request)
    {
        return EmployeeLicense::where('employee_id', $request->employee_id)
        ->where('license_id', $request->license_id)
        ->where('license_code', $request->license_code)
        ->where('product_id', $request->product_id)
        ->whereDate('expiry_date', '>=', Carbon::now()->format('Y-m-d'))
        ->orderBy('id', 'desc')
        ->first();
    }


    public function generate_license(Request $request)
    {
        $fields = $request->validate([
            // 'name' => 'required|unique:licenses|max:255',
            // 'license_no' => 'required|unique:licenses|max:255',
            'employee_id' => 'required',
            'product_id' => 'required',
            'license_id' => 'required',
            'approved_date' => 'required|date',
            'expiry_date' => 'required|date',
        ]);
        $check = $this->check_if_exist($request);
        if ($check) {
            // return response([
            //     "errors" => [
            //         "expiry_date" => [
            //             'License still active. Expiry date: ' . Carbon::parse($check->expiry_date)->format('Y-m-d')
            //         ]
            //     ],
            //     "message" => 'License still active. Expiry date: ' . Carbon::parse($check->expiry_date)->format('Y-m-d')
            // ], 422);
            return response([
                "errors" => [
                    // "expiry_date" => [
                    //     'You already have this product license!'
                    // ]
                ],
                "message" => 'You already own a license for this product.'
            ], 422);
        }

        $items = $request->all();
        $ref_number = $this->check_ref_number($request);
        $items['license_no'] = $request->license_type.carbon::now()->format('ymd').'-'.$request->license_code.sprintf("%05s", $ref_number);
        $items['license_count'] = $ref_number;
        $items['approved'] = 1;
        $items['is_active'] = 1;

        $employee_license = EmployeeLicense::create($items);

        EmployeeLicenseLog::create([
            'employee_license_id' => $employee_license->id,
            'employee_license_status_id' => 1,
            'approved_date' => $request->approved_date,
            'renew_date' => Carbon::now(),
            'expiry_date' => $request->expiry_date,
            'remarks' => 'CREATED'
        ]);

        if ($employee_license) {
            return response($employee_license, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    public function renew_license(Request $request)
    {
        $result = EmployeeLicense::where('id', $request->id)
            ->first();

        if ($result) {
            $result->update([
                'expiry_date' => $request->expiry_date
            ]);
            EmployeeLicenseLog::create([
                'employee_license_id' => $request->id,
                'employee_license_status_id' => 2,
                'approved_date' => $request->approved_date,
                'renew_date' => $request->renew_date,
                'expiry_date' => $request->expiry_date,
                'remarks' => 'RENEW'
            ]);
            return response($result, 201);
        } else {
            return response([
                "errors" => [
                    // "expiry_date" => [
                    //     'You already have this product license!'
                    // ]
                ],
                "message" => 'Please contact administrator.'
            ], 422);
        }
    }


    /**
     * Display the specified resource.
     */
    public function show(EmployeeLicense $employeeLicense)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EmployeeLicense $employeeLicense)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, EmployeeLicense $employeeLicense)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(EmployeeLicense $employeeLicense)
    {
        //
    }
}
