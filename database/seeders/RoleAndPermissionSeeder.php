<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view_transactions',
            'create_transactions',
            'edit_transactions',
            'delete_transactions',
            'import_transactions',
            'view_settlements',
            'create_settlements',
            'approve_settlements',
            'reject_settlements',
            'view_agents',
            'create_agents',
            'edit_agents',
            'delete_agents',
            'view_disputes',
            'create_disputes',
            'resolve_disputes',
            'view_reports',
            'export_reports',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions($permissions);

        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->syncPermissions([
            'view_transactions',
            'create_transactions',
            'edit_transactions',
            'import_transactions',
            'view_settlements',
            'create_settlements',
            'approve_settlements',
            'reject_settlements',
            'view_agents',
            'view_disputes',
            'create_disputes',
            'resolve_disputes',
            'view_reports',
            'export_reports',
        ]);

        $agent = Role::firstOrCreate(['name' => 'agent']);
        $agent->syncPermissions([
            'view_transactions',
            'view_settlements',
            'view_reports',
        ]);
    }
}
