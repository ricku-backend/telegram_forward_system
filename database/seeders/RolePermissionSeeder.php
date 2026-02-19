<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // All permissions
        $permissions = [
            // Company management (super admin only)
            'manage_companies',
            'manage_settings',

            // Dashboard
            'view_dashboard',

            // Bots
            'view_bots',
            'manage_bots',

            // Groups
            'view_groups',
            'manage_groups',

            // Keywords
            'view_keywords',
            'manage_keywords',

            // Forwards / Audit
            'view_forwards',
            'view_audit_logs',
            'export_audit_logs',

            // Scheduled
            'view_scheduled',
            'manage_scheduled_forwards',

            // Users
            'manage_users',

            // Permissions
            'manage_permissions',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Super Admin — gets everything
        $superAdmin = Role::firstOrCreate(['name' => 'super_admin']);
        $superAdmin->syncPermissions(Permission::all());

        // Company Admin — default permissions
        $companyAdmin = Role::firstOrCreate(['name' => 'company_admin']);
        $companyAdmin->syncPermissions([
            'view_dashboard',
            'view_bots',
            'manage_bots',
            'view_groups',
            'manage_groups',
            'view_keywords',
            'manage_keywords',
            'view_forwards',
            'view_audit_logs',
            'export_audit_logs',
            'view_scheduled',
            'manage_scheduled_forwards',
            'manage_users',
            'manage_permissions',
        ]);

        // User — minimal defaults
        $user = Role::firstOrCreate(['name' => 'user']);
        $user->syncPermissions([
            'view_dashboard',
            'view_groups',
            'view_forwards',
            'view_audit_logs',
            'view_scheduled',
        ]);

        $this->command->info('Roles and permissions created/updated successfully!');
    }
}