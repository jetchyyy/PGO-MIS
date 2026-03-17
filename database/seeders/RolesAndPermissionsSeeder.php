<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'dashboard.view', 'label' => 'View Dashboard'],
            ['name' => 'issuance.view', 'label' => 'View Issuance'],
            ['name' => 'items.view', 'label' => 'View Item Catalog'],
            ['name' => 'transfer.view', 'label' => 'View Transfer'],
            ['name' => 'returns.view', 'label' => 'View Returns'],
            ['name' => 'disposal.view', 'label' => 'View Disposal'],
            ['name' => 'approvals.view', 'label' => 'View Approvals'],
            ['name' => 'reports.view', 'label' => 'View Reports'],
            ['name' => 'settings.view', 'label' => 'View Settings'],
            ['name' => 'users.view', 'label' => 'View Users'],
            ['name' => 'white-label.view', 'label' => 'View White Label'],
            ['name' => 'roles.view', 'label' => 'View Roles'],
            ['name' => 'roles.create', 'label' => 'Create Roles'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate($permission);
        }

        $roles = [
            [
                'name' => 'super_admin',
                'label' => 'Super Admin',
                'permissions' => Permission::pluck('name')->toArray(),
            ],
            [
                'name' => 'system_admin',
                'label' => 'System Admin',
                'permissions' => ['dashboard.view', 'issuance.view', 'items.view', 'transfer.view', 'returns.view', 'disposal.view', 'approvals.view', 'reports.view', 'settings.view', 'users.view', 'roles.view', 'roles.create'],
            ],
            [
                'name' => 'property_staff',
                'label' => 'Property Staff',
                'permissions' => ['dashboard.view', 'issuance.view', 'items.view', 'transfer.view', 'returns.view', 'disposal.view', 'reports.view', 'settings.view'],
            ],
            [
                'name' => 'accountable_officer',
                'label' => 'Accountable Officer',
                'permissions' => ['dashboard.view', 'issuance.view', 'reports.view'],
            ],
            [
                'name' => 'approving_official',
                'label' => 'Approving Official',
                'permissions' => ['dashboard.view', 'returns.view', 'approvals.view', 'reports.view'],
            ],
            [
                'name' => 'audit_viewer',
                'label' => 'Audit Viewer',
                'permissions' => ['dashboard.view', 'reports.view'],
            ],
            [
                'name' => 'cms',
                'label' => 'CMS',
                'permissions' => ['dashboard.view'], // Default minimal permissions
            ],
        ];

        foreach ($roles as $roleData) {
            $role = Role::firstOrCreate([
                'name' => $roleData['name'],
                'label' => $roleData['label'],
            ]);

            $role->permissions()->sync(Permission::whereIn('name', $roleData['permissions'])->pluck('id'));
        }
    }
}
