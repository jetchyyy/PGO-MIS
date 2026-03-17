<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RoleController extends Controller
{
    /**
     * Permissions that only Super Admin should be able to manage.
     *
     * @var array<int, string>
     */
    private const SUPER_ADMIN_PERMISSION_NAMES = [
        'white-label.view',
    ];

    public function index(): View
    {
        $roles = Role::with(['permissions', 'users'])->get();

        if (!$this->actorCanManageSuperAdminPermissions()) {
            $roles->each(function (Role $role): void {
                $role->setRelation(
                    'permissions',
                    $role->permissions->reject(
                        fn (Permission $permission): bool => in_array($permission->name, self::SUPER_ADMIN_PERMISSION_NAMES, true)
                    )->values()
                );
            });
        }

        return view('roles.index', compact('roles'));
    }

    public function create(): View
    {
        $permissions = $this->availablePermissions();

        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name',
            'label' => 'required|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create([
            'name' => $validated['name'],
            'label' => $validated['label'],
        ]);

        $role->permissions()->sync($this->syncablePermissionIds($validated['permissions'] ?? []));

        return redirect()->route('roles.index')->with('status', 'Role created successfully.');
    }

    public function edit(Role $role): View
    {
        $permissions = $this->availablePermissions();

        return view('roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id,
            'label' => 'required|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $validated['name'],
            'label' => $validated['label'],
        ]);

        $role->permissions()->sync($this->syncablePermissionIds($validated['permissions'] ?? [], $role));

        return redirect()->route('roles.edit', $role)->with('status', 'Role updated successfully.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        // Prevent deleting roles that have users
        if ($role->users()->exists()) {
            return redirect()->route('roles.index')->withErrors(['role' => 'Cannot delete role that has assigned users.']);
        }

        $role->delete();

        return redirect()->route('roles.index')->with('status', 'Role deleted successfully.');
    }

    private function availablePermissions(): Collection
    {
        $query = Permission::query();

        if (!$this->actorCanManageSuperAdminPermissions()) {
            $query->whereNotIn('name', self::SUPER_ADMIN_PERMISSION_NAMES);
        }

        return $query->orderBy('label')->get();
    }

    /**
     * Keep hidden superadmin-only permissions intact when a system admin edits a role.
     *
     * @param  array<int, mixed>  $submittedPermissionIds
     * @return array<int, int>
     */
    private function syncablePermissionIds(array $submittedPermissionIds, ?Role $role = null): array
    {
        if ($this->actorCanManageSuperAdminPermissions()) {
            return array_map('intval', $submittedPermissionIds);
        }

        $allowedPermissionIds = Permission::query()
            ->whereNotIn('name', self::SUPER_ADMIN_PERMISSION_NAMES)
            ->whereIn('id', $submittedPermissionIds)
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        if ($role === null) {
            return $allowedPermissionIds;
        }

        $hiddenPermissionIds = $role->permissions()
            ->whereIn('name', self::SUPER_ADMIN_PERMISSION_NAMES)
            ->pluck('permissions.id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        return array_values(array_unique([...$allowedPermissionIds, ...$hiddenPermissionIds]));
    }

    private function actorCanManageSuperAdminPermissions(): bool
    {
        $user = Auth::user();

        return $user instanceof User && $user->hasRole(User::ROLE_SUPER_ADMIN);
    }
}
