<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Definisikan semua permissions
        $permissions = [
            // Products
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',

            // Dashboard
            'dashboard.view',

            // Orders
            'orders.view',
            'orders.update',

            // Kitchen
            'kitchen.view',
            'kitchen.serve',

            // Bar
            'bar.view',
            'bar.serve',

            // Reports
            'reports.view',

            // Tables
            'tables.view',
            'tables.create',
            'tables.edit',
            'tables.delete',
            'tables.view-orders',
            'tables.assign-order',
            'tables.unassign-order',
        ];

        // Buat permission jika belum ada
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Roles
        $superAdmin = Role::firstOrCreate(['name' => 'super admin']);
        $superAdmin->syncPermissions(Permission::all());

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions([
            'dashboard.view',
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',
            'orders.view',
            'orders.update',
            'reports.view',
            'tables.view',
            'tables.create',
            'tables.edit',
            'tables.delete',
            'tables.view-orders',
            'tables.assign-order',
            'tables.unassign-order',
        ]);

        $kitchen = Role::firstOrCreate(['name' => 'kitchen']);
        $kitchen->syncPermissions([
            'kitchen.view',
            'kitchen.serve',
        ]);

        $bar = Role::firstOrCreate(['name' => 'bar']);
        $bar->syncPermissions([
            'bar.view',
            'bar.serve',
        ]);
    }
}
