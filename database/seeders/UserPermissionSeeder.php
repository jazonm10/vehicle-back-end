<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

use App\Models\User;

use Illuminate\Support\Facades\Hash;

class UserPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = ['menu user', 'create user', 'edit user', 'view user'];

        $setting = ['menu setting', 'create setting', 'edit setting', 'view setting'];

        $permissions = array_merge(
            $user, $setting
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
                'email' => $value . '@hris.tapsend.click',
                'password' => Hash::make('password')
            ];
            $user = User::create($data);
            $user->assignRole($value);
            $user->givePermissionTo($permission[$value]);

        }
    }
}
