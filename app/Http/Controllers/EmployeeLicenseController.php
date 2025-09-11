<?php

namespace App\Http\Controllers;

use App\Models\EmployeeLicense;

use Illuminate\Http\Request;

class EmployeeLicenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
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
