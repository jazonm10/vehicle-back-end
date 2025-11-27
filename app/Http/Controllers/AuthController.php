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
     * @OA\Post(
     *     path="/api/login",
     *     summary="Authenticate user and return token",
     *     tags={"Auth"},
     *     description="Logs in a user and returns an auth token",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"email", "password"},
     *             @OA\Property(property="email", type="string", example="example@btcpower.com"),
     *             @OA\Property(property="password", type="string", example="password")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Authenticate successfully"
     *     ),
     *     @OA\Response(response=200, description="Successful operation"),
     * )
     */
    public function login(Request $request)
    {

        $request->validate([
            'email' => ['required'],
            'password' => ['required']
        ]);

        $login = $request->input('email');

        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $user = User::where($field, $login)
        ->with(['permissions', 'settings', 'profile', 'employee'])
        ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response(['message' => 'The provide credentials are incorrect.'], 422);
        }

        $token = $user->createToken($user->name);
        $token->accessToken->expires_at = now()->addDays(7);
        $token->accessToken->save();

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
