<?php

namespace App\Http\Controllers;

use App\Models\License;

use Illuminate\Http\Request;

class LicenseController extends Controller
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
        $department_id = $request->input('department_id');
        $respond = License::where('name', 'like', '%'.$filter.'%');

        $respond->orWhere('code', 'like', '%'.$filter.'%');

        $respond->orWhereHas('license_type', function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%');
        });
        $respond->orWhereHas('department', function ($query) use ($filter) { $query->where('name', 'like', '%'.$filter.'%'); });

        if ($department_id) {
            $respond = $respond->where('department_id', $department_id);
        }

        return $respond->with(['license_type', 'department'])->paginate($request->input('per_row'));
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
    public function store(Request  $request)
    {
        $fields = $request->validate([
            'name' => 'required|unique:licenses|max:255',
            // 'license_no' => 'required|unique:licenses|max:255',
            'license_type_id' => 'required'
        ]);

        $result = new License($request->all());
        $result->save();

        if ($result) {
            return response($result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(License $license)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(License $license)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, License $license)
    {
        // $fields = $request->validate([
        //     'name' => 'required|unique:licenses|max:255',
        //     'license_no' => 'required|unique:licenses|max:255'
        // ]);

        $result = License::find($license->id);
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
    public function destroy(License $license)
    {
        //
    }
}
