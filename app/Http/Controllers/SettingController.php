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
     * Get all setting
     * 
     * @OA\Get(
     *     path="/api/setting",
     *     summary="Get list of setting",
     *     tags={"Setting"},
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function index()
    {
        return Setting::all();
    }

    /**
     * Create a new setting
     * 
     * @OA\Post(
     *     path="/api/setting",
     *     summary="Create a new user",
     *     tags={"Setting"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "email"},
     *             required={"address", "email"},
     *             required={"contact", "email"},
     *             @OA\Property(property="name", type="string", example="BTC Power Cebu Inc."),
     *             @OA\Property(property="address", type="string", example="MEPZ1 Main Rd, MEPZ 1, Lapu-Lapu City, Cebu"),
     *             @OA\Property(property="contact", type="string", example="(032) 383 9299"),
     *             @OA\Property(property="logo_link", type="string", example="john@example.com")
     *         )
     *     ),
     *     @OA\Response(response=201, description="User created"),
     * )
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
     * Get a specific setting
     * 
     * @OA\Get(
     *     path="/api/setting/{id}",
     *     summary="Get a setting by ID",
     *     tags={"Setting"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="Setting found"),
     * )
     */
    public function show(Setting $setting)
    {
        return $setting;
    }

    /**
     * Update a setting
     * 
     * @OA\Put(
     *     path="/api/setting/{id}",
     *     summary="Update a setting",
     *     tags={"Setting"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "email"},
     *             required={"address", "email"},
     *             required={"contact", "email"},
     *             @OA\Property(property="name", type="string", example="BTC Power Cebu Inc."),
     *             @OA\Property(property="address", type="string", example="MEPZ1 Main Rd, MEPZ 1, Lapu-Lapu City, Cebu"),
     *             @OA\Property(property="contact", type="string", example="(032) 383 9299"),
     *             @OA\Property(property="logo_link", type="string", example="john@example.com")
     *         )
     *     ),
     *     @OA\Response(response=200, description="User updated"),
     * )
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
     * Delete a setting
     * 
     * @OA\Delete(
     *     path="/api/setting/{id}",
     *     summary="Delete a setting",
     *     tags={"Setting"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=204, description="User setting"),
     * )
     */
    public function destroy(Setting $setting)
    {
        $setting->delete();

        return [ 'message' => 'The post was deleted' ];
    }
}
