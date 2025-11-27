<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;
use App\Models\Profile;
use App\Models\UserSetting;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: [])
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');

        $user = User::query();
        $user->whereNotIn('id', [1]);
        $user->where(function ($query) use ($filter) {
            $query->where('name', 'like', '%'.$filter.'%')
                ->orWhere('email', 'like', '%'.$filter.'%')
                ->orWhereHas('profile', function ($query) use ($filter) {
                $query->whereRaw("CONCAT(first_name, ' ', last_name) like '%" . $filter . "%'");
                });
        });

        return $user->with(['profile', 'roles', 'permissions'])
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
        $user->assignRole('user');
        $user->givePermissionTo(User::default_permission());
        $user->revokePermissionTo(User::default_permission());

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

        $user_setting = UserSetting::create([
            'user_id' => $user->id,
            'is_dark' => 0,
            'theme_header' => '#ffffff',
            'theme_header_text' => '#002855',
            'theme_background' => '#ffffff',
            'theme_button' => '#002855',
            'theme_button_text' => '#ffffff',
            'theme_menu' => '#002855',
            'theme_menu_text' => '#ffffff',
            'theme_input' => '#002855',
            'theme_color' => '#ffffff',
            'theme_background_color' => '#002855',
            'theme_component_header' => '#002855',
            'theme_component_header_text' => '#ffffff'
        ]);

        // Attach image using Spatie MediaLibrary
        $file = $request->hasFile('file');
        if ($file) {
            $profile->addMedia($request->file('file'))
            ->toMediaCollection('images');
            // ->toMediaCollection('profile', 'profile');
        }

        return [
            'user' => $user
        ];
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Profile $profile)
    {
        $profile = Profile::find($profile->id);
        $profile->update([
            'first_name' => $request->get('first_name'),
            'middle_name' => $request->get('middle_name'),
            'last_name' => $request->get('last_name'),
            'gender' => $request->get('gender'),
            'birth_date' => $request->get('birth_date'),
            'contact_number' => $request->get('contact_number'),
            'permanent_address' => $request->get('permanent_address'),
            'present_address' => $request->get('present_address')
        ]);

        $file = $request->hasFile('file');
        if ($file) {
            $profile->clearMediaCollection('images'); // Delete old image
            // $profile->clearMediaCollection('profile'); // Delete old image
            $profile->addMedia($request->file('file'))
            ->toMediaCollection('images');
            // ->toMediaCollection('profile', 'profile'); // Add new image
        }

        return [
            'profile' => $profile
        ];
    }

    public function user_profile(Request $request)
    {
        // Get authenticated user via Sanctum
        $user = $request->user(); // or Auth::user()

        return User::where('id', $user->id)
            ->with(['permissions', 'settings', 'profile', 'employee'])
            ->first(); // use first() since it's a single record
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }

    public function role(Request $request)
    {
        $type = $request->input('type');

        if ($type) {
            if ($type === 'employee') {
                return Role::whereNotIn('id', [1, 2, 3])->get();
            }
        } else {
            $result = Role::where('id', '!=', 1);
            if ($request->input('id')) {
                $result->where('id', '=', $request->input('id'));
            }
            if ($request->input('permissions')) {
                $result->with('permissions');
            }
            return $result->get();
        }

    }

    public function manage_permission (Request $request, $id) {
        $data = $request->all();
        $permission = $request->get('permission');
        $user = User::find($id);
        $user->revokePermissionTo($permission['revoke']);
        $user->givePermissionTo($permission['give']);
        return $user;
    }

    public function manage_password(Request $request, User $user)
    {
        $fields = $request->validate([
            'password' => 'required|confirmed'
        ]);

        $result = User::find($user->id);
        $result->update([
            'password' => Hash::make($request->get('password'))
        ]);

        return response()->json(compact('user'),201);
    }
}
