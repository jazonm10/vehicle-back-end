<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Employee;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;
use App\Models\Profile;
use App\Models\UserSetting;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employee = public_path() . "/employee.json";
        $employee = file_get_contents($employee);
        $employee = json_decode($employee, true);

        foreach ($employee as $key=>$value) {
            $user = User::create([
                'name' => str_replace("@btcpower.com", "", $value['email']),
                'email' => $value['email'],
                'password' => $value['employee_id'],
                'employee_id' => $value['employee_id'],
                'job_title' => '',
                'rfid_no' => $value['rf_id']
            ]);

            $role = Role::findByName($value['user_type']);

            $user->assignRole($value['user_type']);
            $user->givePermissionTo($role->permissions);
            // $user->givePermissionTo(User::default_permission());
            // $user->revokePermissionTo(User::default_permission());

            $employee = Employee::create([
                'user_id' => $user->id,
                'employee_id_no' => $value['employee_id'],
                'department_id' => $value['department_id']
            ]);

            $profile = Profile::create([
                'user_id' => $user->id,
                'first_name' => strtoupper($value['first_name']),
                'middle_name' => '',
                'last_name' => strtoupper($value['last_name']),
                'gender' => 'Male',
                'birth_date' => $value['birthday'],
                'contact_number' => $value['contact'],
                'permanent_address' => '',
                'present_address' => ''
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
        }

    }
}
