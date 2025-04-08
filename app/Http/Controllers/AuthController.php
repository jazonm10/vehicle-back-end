<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profile;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // return 'Hello';
        $fields = $request->validate([
            'name' => 'required:max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',
            'first_name' => 'required:max:255',
            'last_name' => 'required:max:255',
            'gender' => 'required:max:255',
            'birth_date' => 'required:max:255',
            'contact_number' => 'required:max:255',
            'permanent_address' => 'required:max:255',
            'present_address' => 'required:max:255'
        ]);

        $user = User::create($fields);

        $profile = Profile::create([
            'user_id' => $user->id,
            'first_name' => $request->get('first_name'),
            'middle_name' => $request->get('middle_name'),
            'last_name' => $request->get('last_name'),
            'gender' => $request->get('gender'),
            'birth_date' => $request->get('birth_date'),
            'contact_number' => $request->get('contact_number'),
            'permanent_address' => $request->get('permanent_address'),
            'present_address' => $request->get('present_address')
        ]);

        $token = $user->createToken($request->name);

        return [
            'user' => $user,
            'token' => $token->plainTextToken
        ];
    }

    /**
     * Athenticate user
     * 
     * @OA\Get(
     *     path="/api/login",
     *     summary="",
     *     tags={"Auth"},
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
    public function login(Request $request)
    {

        $request->validate([
            'email' => ['required', 'email', 'exists:users'],
            'password' => ['required']
        ]);

        $user = User::where('email', $request->email)
        ->with(['permissions', 'settings'])
        ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return [
                'message' => 'The provide credentials are incorrect.'
            ];
        }

        $token = $user->createToken($user->name);

        return [
            'user' => $user,
            'token' => $token->plainTextToken
        ];

    }

    public function login_production(Request $request)
    {
        
        $request->validate([
            'rfid_no' => ['required', 'exists:users']
        ]);

        $user = User::where('rfid_no', $request->rfid_no)
        ->with(['permissions', 'profile'])
        ->first();

        $token = $user->createToken($user->name);

        return [
            'user' => $user,
            'token' => $token->plainTextToken
        ];

    }

    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();

        return [
            'message' => 'You are logged out.'
        ];
    }
}
