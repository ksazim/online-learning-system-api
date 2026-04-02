<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        // \Spatie\Permission\Models\Permission::create(['name' => 'view courses']);
        // \Spatie\Permission\Models\Permission::create(['name' => 'manage courses']);
        // \Spatie\Permission\Models\Permission::create(['name' => 'manage users']);
        // \Spatie\Permission\Models\Permission::create(['name' => 'access super admin']);

        // Roles
        $user = \Spatie\Permission\Models\Role::create(['name' => 'user']);
        $instructor = \Spatie\Permission\Models\Role::create(['name' => 'instructor']);
        $subscriberAdmin = \Spatie\Permission\Models\Role::create(['name' => 'subscriber_admin']);
        $superAdmin = \Spatie\Permission\Models\Role::create(['name' => 'super_admin']);

        // Assign permissions
        // $user->givePermissionTo('view courses');

        // $subscriberAdmin->givePermissionTo([
        //     'view courses',
        //     'manage courses',
        // ]);

        // $superAdmin->givePermissionTo(\Spatie\Permission\Models\Permission::all());
    }
}
