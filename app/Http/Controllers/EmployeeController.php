<?php

namespace App\Http\Controllers;

use App\Models\Employee;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;
use App\Models\Profile;
use App\Models\UserSetting;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public static function middleware ()
    {
        return [
            new Middleware('auth:sanctum', except: ['clean', 'employee_access'])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $filter = $request->input('filter');
        $respond = Employee::whereHas('user', function ($query) use ($filter) {
            $query->whereHas('profile', function ($query) use ($filter) {
                $query->whereRaw("CONCAT(first_name, ' ', last_name) like '%" . $filter . "%'");
            });
            $query->orWhere('employee_id', 'like', '%'.$filter.'%');
            $query->orWhere('rfid_no', 'like', '%'.$filter.'%');

        });
        return $respond->with(['user.profile', 'licenses', 'department', 'user.roles'])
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
            'rfid_no' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'role' => 'required',
            'first_name' => 'required:max:255',
            'last_name' => 'required:max:255',
            'gender' => 'required:max:255',
            'birth_date' => 'required:max:255',
            'contact_number' => 'required:max:255'
        ]);

        $role = $request->get('role', 'process_engineer');

        $rfid_no = $request->get('rfid_no');

        $roles = ["process_engineer", "quality"];

        if (in_array($role, $roles)) {
            $fields['password'] = Hash::make($request->get('employee_id_no'));
            $fields['name'] = $request->get('employee_id_no');
        } else {
            $fields['password'] = Hash::make($rfid_no);
            $fields['name'] = $rfid_no;
        }

        $user = User::create($fields);
        $user->assignRole($request->get('role', 'process_engineer'));
        $user->givePermissionTo(User::default_permission());
        // $user->revokePermissionTo(User::default_permission());

        $employee = Employee::create([
            'user_id' => $user->id,
            'employee_id_no' => $request->get('employee_id_no'),
            'department_id' => $request->get('department_id')
        ]);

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
            ->toMediaCollection('profile', 'profile');
        }

        if ($user) {
            return response($user, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $data = $request->all();

        $employee_result = Employee::find($employee->id);
        $employee_result->update([
            'employee_id_no' => $data['employee_id_no'],
            'department_id' => $data['department_id']
        ]);

        $user = User::find($employee_result->user_id);
        $user->update([
            'rfid_no' => $data['rfid_no']
        ]);

        $profile = Profile::where('user_id', $user->id)->first();
        $profile->update([
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'],
            'last_name' => $data['last_name'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'],
            'contact_number' => $data['contact_number']
            // 'permanent_address' => $data['permanent_address'],
            // 'present_address' => $data['present_address']
        ]);

        if ($employee_result) {
            return response($employee_result, 201);
        } else {
            return response('Their seems to be a problem, with the request.', 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        //
    }

    public function employee_access(Request $request)
    {

        // $request->validate([
        //     'rfid_no' => ['required']
        // ]);

        $rfid_no = $request->input('rfid_no');

        if (!$rfid_no) {
            return response(['message' => 'required rfid_no'], 422);
        }

        $user = User::where('rfid_no', $rfid_no)
        ->with(['profile', 'employee'])
        ->first();

        if (!$user) {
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
}
