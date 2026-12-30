<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'admin' => ['products.create', 'products.delete', 'orders.view-all', 'orders.confirm'],
            'customer' => ['orders.create', 'orders.view-own', 'orders.cancel'],
        ];

        foreach ($permissions as $guard => $names) {
            $role = Role::firstOrCreate(['name' => 'admins', 'guard_name' => 'admin']);

            foreach ($names as $name) {
                $permission = Permission::firstOrCreate(['name' => $name, 'guard_name' => $guard]);
                $role->givePermissionTo($permission);
            }
        }
    }
}
