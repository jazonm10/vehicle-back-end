<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;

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
        });
        return $respond->with(['user.profile', 'licenses'])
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
            'name' => 'required|unique:licenses|max:255',
            'license_no' => 'required|unique:licenses|max:255'
        ]);

        $result = new Employee($request->all());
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
        $result = Employee::find($license->id);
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
