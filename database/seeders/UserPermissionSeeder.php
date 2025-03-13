<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;
use App\Models\Profile;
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

        $appointment = ['menu appointment', 'create appointment', 'edit appointment', 'view appointment'];

        $patient = ['menu patient', 'create patient', 'edit patient', 'view patient'];

        $setting = ['menu setting', 'create setting', 'edit setting', 'view setting'];

        $permissions = array_merge(
            $user, $appointment, $patient, $setting
        );

        foreach ($permissions as $key=>$value) {
            Permission::create(['name' => $value]);
        }

        $permission = [];
        $permission['super_admin'] = Permission::all();
        $permission['admin'] = $permissions;
        $permission['user'] = $permissions;

        $role = Role::create(['name' => 'super_admin', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['super_admin']);

        $role = Role::create(['name' => 'admin', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['admin']);

        $role = Role::create(['name' => 'user', 'guard_name' => 'api']);
        $role->givePermissionTo($permission['user']);

        $list_role = Role::all()->pluck('name');

        foreach ($list_role as $key=>$value) {
            var_dump('create user based on role ' . $key . ' name - ' . $value);

            $data = [
                'name' => $value,
                'email' => $value . '@btcpower.com',
                'password' => Hash::make('password')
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
                'theme_header' => 'background: #002855',
                'theme_background' => 'background: #ffffff',
                'theme_button' => 'background: #002855',
                'theme_menu' => 'background: linear-gradient(172deg, rgba(0,40,85,1) 56%, rgba(98,187,70,1) 100%);',
                'theme_input' => '#002855'
            ]);

        }
    }
}
