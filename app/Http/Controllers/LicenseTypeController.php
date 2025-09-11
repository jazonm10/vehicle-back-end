<?php

namespace App\Http\Controllers;

use App\Models\LicenseType;

use Illuminate\Http\Request;

class LicenseTypeController extends Controller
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
        $respond = LicenseType::where('name', 'like', '%'.$filter.'%');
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
    public function store(StoreLicenseTypeRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(LicenseType $licenseType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LicenseType $licenseType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLicenseTypeRequest $request, LicenseType $licenseType)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LicenseType $licenseType)
    {
        //
    }
}
