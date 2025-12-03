<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Buat permission
        $permissions = [
            'product-create',
            'product-edit',
            'product-delete',
            'order-view',
            'order-edit',
            // tambahkan lainnya
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Buat role admin dan assign semua permission
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->syncPermissions($permissions);

        // Buat role user
        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo('order-view'); // contoh
    }
}
