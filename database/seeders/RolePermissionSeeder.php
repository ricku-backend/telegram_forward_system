<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions (use firstOrCreate to avoid duplicates)
        $permissions = [
            'manage_companies',
            'manage_bots',
            'manage_groups',
            'manage_keywords',
            'view_audit_logs',
            'manage_users',
            'manage_scheduled_forwards',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->syncPermissions(Permission::all());

        $companyAdmin = Role::firstOrCreate(['name' => 'company_admin']);
        $companyAdmin->syncPermissions([
            'manage_bots',
            'manage_groups',
            'manage_keywords',
            'view_audit_logs',
            'manage_users',
            'manage_scheduled_forwards',
        ]);

        $user = Role::firstOrCreate(['name' => 'user']);
        $user->syncPermissions([
            'view_audit_logs',
        ]);

        $this->command->info('Roles and permissions created/updated successfully!');
    }
}
