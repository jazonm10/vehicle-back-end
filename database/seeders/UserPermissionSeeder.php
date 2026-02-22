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

        $vehicle = ['menu vehicle', 'create vehicle', 'edit vehicle', 'view vehicle'];
        $customer = ['menu customer', 'create customer', 'edit customer', 'view customer'];
        $sales = ['menu sales', 'create sales', 'edit sales', 'view sales'];

        $setting = ['menu setting', 'create setting', 'edit setting', 'view setting'];

        $permissions = array_merge(
            $user,

            $vehicle,
            $customer,
            $sales
        );

        foreach ($permissions as $key=>$value) {
            Permission::create(['name' => $value]);
        }

        $permission = [];
        $permission['super_admin'] = Permission::all();
        $permission['admin'] = $permissions;
        $permission['user'] = $permissions;

        $permission['manager'] = array_merge(
            $vehicle,
            $customer,
            $sales
        );
        
        $permission['employee'] = array_merge(
            $vehicle,
            $customer,
            $sales
        );

        $role = Role::create(['name' => 'super_admin', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['super_admin']);

        $role = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['admin']);

        $role = Role::create(['name' => 'user', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['user']);

        $role = Role::create(['name' => 'manager', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['manager']);

        $role = Role::create(['name' => 'employee', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['employee']);

        $list_role = Role::all()->pluck('name');

        foreach ($list_role as $key=>$value) {
            var_dump('create user based on role ' . $key . ' name - ' . $value);

            $data = [
                'name' => $value,
                'email' => $value . '@company_name.com',
                'password' => Hash::make('password'),
                'rfid_no' => $faker->unique()->ean8
            ];
            $user = User::create($data);
            $user->assignRole($value);
            $user->givePermissionTo($permission[$value]);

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
    }
}
