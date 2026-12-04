<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUser;
use App\Http\Requests\UpdateUser;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);

        $filters = $request->only(['role', 'department_id', 'organization_id', 'search']);
        $users = $this->userService->getAllUsers($filters);
        $departments = \App\Models\Department::all();
        $organizations = \App\Models\Organization::all();
        $roles = \App\Models\Role::all();

        return view('users.index', compact('users', 'departments', 'organizations', 'roles'));
    }

    public function create()
    {
        $this->authorize('create', User::class);

        $departments = \App\Models\Department::all();
        $organizations = \App\Models\Organization::all();
        $roles = \App\Models\Role::all();

        return view('users.create', compact('departments', 'organizations', 'roles'));
    }

    public function store(StoreUser $request)
    {
        $this->authorize('create', User::class);

        try {
            $user = $this->userService->createUser($request->validated());

            return redirect()
                ->route('users.show', $user)
                ->with('success', 'User created successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(User $user)
    {
        $this->authorize('view', $user);

        $user->load(['department', 'organization', 'roles', 'roles.permissions']);

        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        $departments = \App\Models\Department::all();
        $organizations = \App\Models\Organization::all();
        $roles = \App\Models\Role::all();

        return view('users.edit', compact('user', 'departments', 'organizations', 'roles'));
    }

    public function update(UpdateUser $request, User $user)
    {
        $this->authorize('update', $user);

        try {
            $user = $this->userService->updateUser($user, $request->validated());

            return redirect()
                ->route('users.show', $user)
                ->with('success', 'User updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        try {
            $this->userService->deleteUser($user);

            return redirect()
                ->route('users.index')
                ->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }

    public function toggleStatus(User $user)
    {
        $this->authorize('update', $user);

        try {
            $user = $this->userService->toggleUserStatus($user);

            $status = $user->is_active ? 'activated' : 'deactivated';

            return redirect()
                ->route('users.index')
                ->with('success', "User {$status} successfully.");
        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }

    public function permissions(User $user)
    {
        $this->authorize('update', $user);

        $user->load('permissions');
        $allPermissions = \App\Models\Permission::all();

        return view('users.permissions', compact('user', 'allPermissions'));
    }

    public function updatePermissions(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'permissions' => ['array'],
            'permissions.*' => ['exists:permissions,name'],
        ]);

        try {
            $user = $this->userService->assignPermissions($user, $request->permissions);

            return redirect()
                ->route('users.show', $user)
                ->with('success', 'Permissions updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }

    public function roles(User $user)
    {
        $this->authorize('update', $user);

        $user->load('roles');
        $allRoles = \App\Models\Role::all();

        return view('users.roles', compact('user', 'allRoles'));
    }

    public function updateRole(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'role' => ['required', 'exists:roles,name'],
        ]);

        try {
            $user = $this->userService->assignRole($user, $request->role);

            return redirect()
                ->route('users.show', $user)
                ->with('success', 'Role updated successfully.');
        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }

    public function removeRole(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'role' => ['required', 'exists:roles,name'],
        ]);

        try {
            $user = $this->userService->removeRole($user, $request->role);

            return redirect()
                ->route('users.show', $user)
                ->with('success', 'Role removed successfully.');
        } catch (\Exception $e) {
            return back()
                ->with('error', $e->getMessage());
        }
    }

    // Super Admin - Role Management
    public function rolesIndex()
    {
        $this->authorize('viewAny', \App\Models\Role::class);

        $roles = \App\Models\Role::with('permissions')->get()->sortBy('name');
        
        // Get user count for each role
        $roles = $roles->map(function ($role) {
            $role->user_count = \App\Models\User::whereHas('roles', function($q) use ($role) {
                $q->where('name', $role->name);
            })->count();
            return $role;
        });

        // Get all permissions grouped by module
        $allPermissions = \App\Models\Permission::all()->groupBy('module');

        // Define role descriptions
        $roleDescriptions = [
            'user' => 'Students and faculty who use campus facilities, borrow equipment, and manage their own resources.',
            'school_officer' => 'Manages school-owned facilities, equipment, resources, reservations, and borrowing operations.',
            'admin' => 'Responsible for system reports, analytics, and operational monitoring.',
            'super_admin' => 'Responsible for system administration, user roles, permissions, system configuration, and monitoring.',
        ];

        return view('roles.index', compact('roles', 'allPermissions', 'roleDescriptions'));
    }

    public function createRole()
    {
        $this->authorize('create', \App\Models\Role::class);

        $permissions = \App\Models\Permission::all();

        return view('roles.create', compact('permissions'));
    }

    public function storeRole(Request $request)
    {
        $this->authorize('create', \App\Models\Role::class);

        $request->validate([
            'name' => 'required|string|unique:roles,name',
            'display_name' => 'required|string',
            'description' => 'nullable|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = \App\Models\Role::create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    public function showRole(\App\Models\Role $role)
    {
        $this->authorize('view', $role);

        $role->load('permissions');

        return view('roles.show', compact('role'));
    }

    public function editRole(\App\Models\Role $role)
    {
        $this->authorize('update', $role);

        $permissions = \App\Models\Permission::all();

        return view('roles.edit', compact('role', 'permissions'));
    }

    public function updateRoleModel(Request $request, \App\Models\Role $role)
    {
        $this->authorize('update', $role);

        $request->validate([
            'display_name' => 'required|string',
            'description' => 'nullable|string',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'display_name' => $request->display_name,
            'description' => $request->description,
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroyRole(\App\Models\Role $role)
    {
        $this->authorize('delete', $role);

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }

    // Super Admin - Permission Management
    public function permissionsIndex()
    {
        $this->authorize('viewAny', \App\Models\Permission::class);

        $permissions = \App\Models\Permission::with('roles')->get();

        // Group permissions by module (extracted from permission name)
        $groupedPermissions = $permissions->groupBy(function ($permission) {
            // Extract module from permission name (e.g., "manage_users" -> "Users")
            $parts = explode('_', $permission->name);
            if (count($parts) >= 2) {
                return ucfirst($parts[1]); // Second part is usually the module
            }
            return 'General';
        })->sortKeys();

        return view('permissions.index', compact('permissions', 'groupedPermissions'));
    }

    public function createPermission()
    {
        $this->authorize('create', \App\Models\Permission::class);

        return view('permissions.create');
    }

    public function storePermission(Request $request)
    {
        $this->authorize('create', \App\Models\Permission::class);

        $request->validate([
            'name' => 'required|string|unique:permissions,name',
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        \App\Models\Permission::create([
            'name' => $request->name,
            'display_name' => $request->display_name,
            'description' => $request->description,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission created successfully.');
    }

    public function showPermission(\App\Models\Permission $permission)
    {
        $this->authorize('view', $permission);

        $permission->load('roles');

        return view('permissions.show', compact('permission'));
    }

    public function editPermission(\App\Models\Permission $permission)
    {
        $this->authorize('update', $permission);

        return view('permissions.edit', compact('permission'));
    }

    public function updatePermission(Request $request, \App\Models\Permission $permission)
    {
        $this->authorize('update', $permission);

        $request->validate([
            'display_name' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $permission->update([
            'display_name' => $request->display_name,
            'description' => $request->description,
        ]);

        return redirect()->route('permissions.index')->with('success', 'Permission updated successfully.');
    }

    public function destroyPermission(\App\Models\Permission $permission)
    {
        $this->authorize('delete', $permission);

        $permission->delete();

        return redirect()->route('permissions.index')->with('success', 'Permission deleted successfully.');
    }

    // Super Admin - System Configuration
    public function systemConfiguration()
    {
        $this->authorize('manageSystem', User::class);

        $config = [
            'app_name' => config('app.name'),
            'app_url' => config('app.url'),
            'maintenance_mode' => app()->isDownForMaintenance(),
        ];

        return view('system.configuration', compact('config'));
    }

    public function updateSystemConfiguration(Request $request)
    {
        $this->authorize('manageSystem', User::class);

        $request->validate([
            'app_name' => 'required|string|max:255',
            'maintenance_mode' => 'boolean',
        ]);

        return redirect()->route('system.configuration')->with('success', 'System configuration updated successfully.');
    }
}
