<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\TelegramGroup;
use App\Models\TelegramBot;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    /**
     * Show the permission management page.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Get roles that this user can manage
        if ($user->isSuperAdmin()) {
            $manageableRoles = Role::whereIn('name', ['company_admin', 'user'])->get();
        } elseif ($user->isCompanyAdmin()) {
            $manageableRoles = Role::where('name', 'user')->get();
        } else {
            abort(403);
        }

        $allPermissions = $this->getTogglablePermissions($user);
        $permissionGroups = $this->groupPermissions($allPermissions);

        return view('permissions.index', compact('manageableRoles', 'permissionGroups'));
    }

    /**
     * Update permissions for a role.
     */
    public function updateRole(Request $request, Role $role)
    {
        $user = $request->user();

        if (!$this->canManageRole($user, $role)) {
            abort(403, 'You cannot manage this role.');
        }

        $permissions = $request->input('permissions', []);
        $allowedPermissions = $this->getTogglablePermissions($user)->pluck('name')->toArray();
        $filteredPermissions = array_intersect($permissions, $allowedPermissions);

        $role->syncPermissions($filteredPermissions);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', "Permissions for " . ucwords(str_replace('_', ' ', $role->name)) . " role updated successfully.");
    }

    /**
     * Show user-specific permissions page.
     */
    public function userPermissions(Request $request)
    {
        $authUser = $request->user();

        $users = User::with(['company', 'roles', 'permissions'])
            ->when($authUser->isSuperAdmin(), function ($q) {
                // Super admin can manage company_admin and user roles
                $q->whereIn('role', ['company_admin', 'user']);
            })
            ->when($authUser->isCompanyAdmin(), function ($q) use ($authUser) {
                // Company admin can only manage users in their company
                $q->where('role', 'user')
                  ->where('company_id', $authUser->company_id);
            })
            ->latest()
            ->paginate(15);

        $allPermissions = $this->getTogglablePermissions($authUser);
        $permissionGroups = $this->groupPermissions($allPermissions);

        return view('permissions.user-permissions', compact('users', 'permissionGroups'));
    }

    /**
     * Update permissions for a specific user.
     */
    public function updateUserPermissions(Request $request, User $targetUser)
    {
        $authUser = $request->user();

        // Validate access
        if (!$this->canManageUser($authUser, $targetUser)) {
            abort(403, 'You cannot manage this user.');
        }

        $permissions = $request->input('permissions', []);
        $allowedPermissions = $this->getTogglablePermissions($authUser)->pluck('name')->toArray();
        $filteredPermissions = array_intersect($permissions, $allowedPermissions);

        // Get the user's role permissions for comparison
        $rolePermissions = $targetUser->getPermissionsViaRoles()->pluck('name')->toArray();

        // Only store DIRECT permissions that differ from role
        // If a permission is already granted by the role, we don't need to add it directly
        // If a permission is NOT in the role but IS checked, add it directly (extra access)
        // If a permission IS in the role but NOT checked, we need to revoke via direct permission
        $directPermissions = [];

        foreach ($allowedPermissions as $perm) {
            $isInRole = in_array($perm, $rolePermissions);
            $isChecked = in_array($perm, $filteredPermissions);

            if ($isChecked && !$isInRole) {
                // Extra permission not from role — give directly
                $directPermissions[] = $perm;
            }
            // If checked and in role — no direct permission needed (role handles it)
            // If not checked and not in role — no action needed
            // If not checked but in role — we can't "revoke" a role permission via Spatie directly
            //   So we store it differently (see note below)
        }

        $targetUser->syncPermissions($directPermissions);

        // Store revoked permissions (permissions the role gives but we want to deny for this user)
        $revokedPermissions = [];
        foreach ($allowedPermissions as $perm) {
            $isInRole = in_array($perm, $rolePermissions);
            $isChecked = in_array($perm, $filteredPermissions);

            if (!$isChecked && $isInRole) {
                $revokedPermissions[] = $perm;
            }
        }

        // Store revoked permissions as a JSON field or in a separate table
        // For simplicity, we'll use a meta column approach via cache/settings
        $targetUser->update(['revoked_permissions' => json_encode($revokedPermissions)]);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', "Permissions for {$targetUser->name} updated successfully.");
    }

    /**
     * Show user group assignments page.
     */
    public function userGroups(Request $request)
    {
        $authUser = $request->user();

        $users = User::with(['company', 'roles', 'telegramGroups'])
            ->where('role', 'user')
            ->when(!$authUser->isSuperAdmin(), fn($q) => $q->where('company_id', $authUser->company_id))
            ->latest()
            ->paginate(15);

        $groups = TelegramGroup::with('telegramBot')
            ->whereHas('telegramBot', function ($q) use ($authUser) {
                if (!$authUser->isSuperAdmin()) {
                    $q->where('company_id', $authUser->company_id);
                }
            })
            ->where('is_active', true)
            ->get();

        return view('permissions.user-groups', compact('users', 'groups'));
    }

    /**
     * Update group assignments for a user.
     */
    public function updateUserGroups(Request $request, User $user)
    {
        $authUser = $request->user();

        if (!$authUser->isSuperAdmin() && $user->company_id !== $authUser->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'group_ids' => 'nullable|array',
            'group_ids.*' => 'exists:telegram_groups,id',
        ]);

        $groupIds = $validated['group_ids'] ?? [];

        if (!$authUser->isSuperAdmin()) {
            $companyGroupIds = TelegramGroup::whereHas('telegramBot', function ($q) use ($authUser) {
                $q->where('company_id', $authUser->company_id);
            })->pluck('id')->toArray();

            $groupIds = array_intersect($groupIds, $companyGroupIds);
        }

        $user->telegramGroups()->sync($groupIds);

        return back()->with('success', "Group access for {$user->name} updated successfully.");
    }

    // ──────────────────────────────────────
    // Helper Methods
    // ──────────────────────────────────────

    private function getTogglablePermissions($user)
    {
        $exclude = ['manage_companies', 'manage_settings'];

        if (!$user->isSuperAdmin()) {
            $exclude[] = 'manage_permissions';
        }

        return Permission::whereNotIn('name', $exclude)->orderBy('name')->get();
    }

    private function groupPermissions($permissions)
    {
        $groups = [
            'Dashboard' => ['icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'permissions' => []],
            'Bots' => ['icon' => 'M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z', 'permissions' => []],
            'Groups' => ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'permissions' => []],
            'Keywords' => ['icon' => 'M7 20l4-16m2 16l4-16M6 9h14M4 15h14', 'permissions' => []],
            'Forwards & Audit' => ['icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'permissions' => []],
            'Scheduled' => ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'permissions' => []],
            'Users & Permissions' => ['icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'permissions' => []],
        ];

        $mapping = [
            'view_dashboard' => 'Dashboard',
            'view_bots' => 'Bots',
            'manage_bots' => 'Bots',
            'view_groups' => 'Groups',
            'manage_groups' => 'Groups',
            'view_keywords' => 'Keywords',
            'manage_keywords' => 'Keywords',
            'view_forwards' => 'Forwards & Audit',
            'view_audit_logs' => 'Forwards & Audit',
            'export_audit_logs' => 'Forwards & Audit',
            'view_scheduled' => 'Scheduled',
            'manage_scheduled_forwards' => 'Scheduled',
            'manage_users' => 'Users & Permissions',
            'manage_permissions' => 'Users & Permissions',
        ];

        $labels = [
            'view_dashboard' => 'View Dashboard',
            'view_bots' => 'View Bots',
            'manage_bots' => 'Create / Edit / Delete Bots',
            'view_groups' => 'View Groups',
            'manage_groups' => 'Create / Edit / Delete Groups',
            'view_keywords' => 'View Keywords',
            'manage_keywords' => 'Create / Edit / Delete Keywords',
            'view_forwards' => 'View Forward Logs',
            'view_audit_logs' => 'View Audit Log Page',
            'export_audit_logs' => 'Export Audit Logs (CSV)',
            'view_scheduled' => 'View Scheduled Messages',
            'manage_scheduled_forwards' => 'Create / Edit / Delete Scheduled',
            'manage_users' => 'Manage Users',
            'manage_permissions' => 'Manage Permissions',
        ];

        foreach ($permissions as $permission) {
            $category = $mapping[$permission->name] ?? 'Other';
            if (isset($groups[$category])) {
                $groups[$category]['permissions'][] = [
                    'name' => $permission->name,
                    'label' => $labels[$permission->name] ?? ucwords(str_replace('_', ' ', $permission->name)),
                ];
            }
        }

        return array_filter($groups, fn($g) => count($g['permissions']) > 0);
    }

    private function canManageRole($user, Role $role): bool
    {
        if ($user->isSuperAdmin()) {
            return in_array($role->name, ['company_admin', 'user']);
        }
        if ($user->isCompanyAdmin()) {
            return $role->name === 'user';
        }
        return false;
    }

    private function canManageUser($authUser, User $targetUser): bool
    {
        if ($authUser->isSuperAdmin()) {
            return in_array($targetUser->role, ['company_admin', 'user']);
        }
        if ($authUser->isCompanyAdmin()) {
            return $targetUser->role === 'user' && $targetUser->company_id === $authUser->company_id;
        }
        return false;
    }
}