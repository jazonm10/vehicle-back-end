<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;
use App\Models\Profile;
use App\Models\Employee;
use App\Models\UserSetting;

use Illuminate\Support\Facades\Hash;

use Faker\Generator as Faker;

class UserPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $user = ['menu user', 'create user', 'edit user', 'view user', 'manage user password', 'manage user permission'];

        $kit = ['menu kit', 'create kit', 'edit kit', 'view kit'];
        $kit_item = ['menu kit item', 'create kit item', 'edit kit item', 'view kit item'];
        $kit_item_serial = ['menu kit item serial', 'create kit item serial', 'edit kit item serial', 'view kit item serial'];

        $product = ['menu product', 'create product', 'edit product', 'view product'];
        $product_segment = ['menu product segment', 'create product segment', 'edit product segment', 'view product segment'];
        $product_segment_process = ['menu product segment process', 'create product segment process', 'edit product segment process', 'view product segment process'];

        $product_item = ['menu product item', 'create product item', 'edit product item', 'view product item'];

        $manufacture_order = ['menu manufacture order', 'create manufacture order', 'edit manufacture order', 'view manufacture order'];
        $manufacture_order_segment = ['menu manufacture order segment', 'create manufacture order segment', 'edit manufacture order segment', 'view manufacture order segment'];

        $torque_tools = ['menu torque tools', 'create torque tools', 'edit torque tools', 'view torque tools'];

        $quality_inspection = ['menu quality inspection', 'create quality inspection', 'edit quality inspection', 'view quality inspection'];

        $manage_license = ['menu license', 'create license', 'edit license', 'view license'];
        $manage_employee_license = ['menu employee license', 'create employee license', 'edit employee license', 'view employee license'];

        $employee = ['menu employee', 'create employee', 'edit employee', 'view employee'];
        $department = ['menu department', 'create department', 'edit department', 'view department'];

        $setting = ['menu setting', 'create setting', 'edit setting', 'view setting'];

        $permissions = array_merge(
            $user,

            $kit,
            $kit_item,
            $kit_item_serial,

            $product,
            $product_segment,
            $product_segment_process,

            $product_item,

            $manufacture_order,
            $manufacture_order_segment,

            $torque_tools,

            $quality_inspection,

            $setting,

            $manage_license,
            $manage_employee_license,

            $employee,
            $department
        );

        foreach ($permissions as $key=>$value) {
            Permission::create(['name' => $value]);
        }

        $permission = [];
        $permission['super_admin'] = Permission::all();
        $permission['admin'] = $permissions;
        $permission['user'] = $permissions;

        $permission['process_engineer'] = array_merge(
            $product, $product_segment, $product_segment_process,
            $manufacture_order, $manufacture_order_segment
        );
        $permission['operator'] = array_merge(
            $product, $product_segment, $product_segment_process,
            $manufacture_order, $manufacture_order_segment
        );
        $permission['quality'] = array_merge(
            $quality_inspection,
            $product, $product_segment, $product_segment_process,
            $manufacture_order, $manufacture_order_segment
        );
        $permission['testing'] = array_merge(
            $manage_license, $manage_employee_license,
            $employee, $department, $product_item
        );

        $role = Role::create(['name' => 'super_admin', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['super_admin']);

        $role = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['admin']);

        $role = Role::create(['name' => 'user', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['user']);

        $role = Role::create(['name' => 'process_engineer', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['process_engineer']);

        $role = Role::create(['name' => 'operator', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['operator']);

        $role = Role::create(['name' => 'quality', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['quality']);

        $role = Role::create(['name' => 'testing', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['testing']);

        $list_role = Role::all()->pluck('name');

        foreach ($list_role as $key=>$value) {
            var_dump('create user based on role ' . $key . ' name - ' . $value);

            $data = [
                'name' => $value,
                'email' => $value . '@btcpower.com',
                'password' => Hash::make('password'),
                'rfid_no' => $faker->unique()->ean8
            ];
            $user = User::create($data);
            $user->assignRole($value);
            $user->givePermissionTo($permission[$value]);

            if (!in_array($value, ['super_admin', 'admin'])) {
                Employee::create([
                    'user_id' => $user->id,
                    'employee_id_no' => $faker->unique()->ean8,
                    'department_id' => 1
                ]);
            }

            // $admin = array_merge(
            //     $user,
            //     $setting
            // );
            // $operator = array_merge(
            //     $kit,
            //     $kit_item,
            //     $kit_item_serial,

            //     $product,
            //     $product_segment,
            //     $product_segment_process,

            //     $manufacture_order,
            //     $manufacture_order_segment,

            //     $torque_tools
            // );
            // if ($value == 'operator') {
            //     $user->revokePermissionTo(array_merge(
            //         $admin,
            //         $quality_inspection
            //     ));
            // }
            // if ($value == 'operator') {
            //     $user->revokePermissionTo(array_merge(
            //         $operator,
            //         $quality_inspection
            //     ));
            // }

            $profile = Profile::create([
                'user_id' => $user->id,
                'first_name' => $faker->firstName,
                'middle_name' => '',
                'last_name' => $faker->lastName,
                'gender' => 'Gender',
                'birth_date' => $faker->dateTime,
                'contact_number' => $faker->phoneNumber,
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

        // $user_file = public_path() . "/user.json";
        // $user_file = file_get_contents($user_file);
        // $user = json_decode($user_file, true);

        // foreach ($user as $key=>$value) {
        //     var_dump('create user based on role ' . $value['employee_id']);
        //     $data = [
        //         'name' => $value['user_name'],
        //         'email' => $value['email_address'],
        //         'password' => Hash::make($value['employee_id']),
        //         'rfid_no' => $value['rfid_no'],
        //         'employee_id' => $value['employee_id'],
        //         'job_title' => $value['job_title']
        //     ];
        //     $user = User::create($data);
        //     $user->assignRole('user');
        //     $user->givePermissionTo($permission['user']);

        //     $profile_details = [
        //         'user_id' => $user->id,
        //         'first_name' => $value['first_name'],
        //         'middle_name' => $value['middle_name'],
        //         'last_name' => $value['last_name'],
        //         'gender' => $value['gender'],
        //         'birth_date' => $value['birthdate'],
        //         'contact_number' => $value['contact'],
        //         'permanent_address' => '',
        //         'present_address' => ''
        //     ];
        //     $profile = new Profile($profile_details);
        //     $profile->save();
        // }
    }
}
