<?php

namespace App\Http\Controllers;

use App\Models\EmployeeLicense;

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
        return $respond->with(['employee', 'product', 'license'])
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
            return response([
                "errors" => [
                    "expiry_date" => [
                        'License still active. Expiry date: ' . Carbon::parse($check->expiry_date)->format('Y-m-d')
                    ]
                ],
                "message" => 'License still active. Expiry date: ' . Carbon::parse($check->expiry_date)->format('Y-m-d')
            ], 422);
        }

        $items = $request->all();
        $ref_number = $this->check_ref_number($request);
        $items['license_no'] = $request->license_type.carbon::now()->format('ymd').'-'.$request->license_code.sprintf("%05s", $ref_number);
        $items['license_count'] = $ref_number;
        $items['approved'] = 1;
        $items['is_active'] = 1;

        $employee = EmployeeLicense::create($items);

        if ($employee) {
            return response($employee, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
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
