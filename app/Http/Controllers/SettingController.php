<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Illuminate\Http\Request;

class SettingController extends Controller implements HasMiddleware
{
    public static function middleware () 
    {
        return [
            new Middleware('auth:sanctum', except: ['index', 'show'])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Setting::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'contact' => 'required',
            'tin_number' => 'required',
            'license_key' => 'required'
        ]);

        $result = Setting::create($fields);

        return [ 'post' => $result ];
    }

    /**
     * Display the specified resource.
     */
    public function show(Setting $setting)
    {
        return $setting;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Setting $setting)
    {
        $fields = $request->validate([
            'name' => 'required',
            'address' => 'required',
            'contact' => 'required',
            'tin_number' => 'required',
            'license_key' => 'required'
        ]);

        $setting->update($fields);

        return [ 'post' => $result ];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Setting $setting)
    {
        $setting->delete();

        return [ 'message' => 'The post was deleted' ];
    }
}
