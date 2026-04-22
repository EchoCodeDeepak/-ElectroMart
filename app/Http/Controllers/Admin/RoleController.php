<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    protected function getPermissionGroups(): array
    {
        return config('permissions.groups', []);
    }

    protected function getPermissionModels()
    {
        $permissionNames = collect($this->getPermissionGroups())
            ->flatMap(fn($items) => collect($items)->pluck('name'))
            ->unique()
            ->values()
            ->all();

        return Permission::whereIn('name', $permissionNames)->get()->keyBy('name');
    }

    public function index()
    {
        abort_if(!auth()->user()->can('view roles'), 403);

        $roles = Role::with('permissions')->paginate(10);
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        abort_if(!auth()->user()->can('create role'), 403);

        $groups = $this->getPermissionGroups();
        $permissions = $this->getPermissionModels();

        return view('admin.roles.create', compact('groups', 'permissions'));
    }

    public function store(Request $request)
    {
        abort_if(!auth()->user()->can('create role'), 403);

        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role = Role::create(['name' => $request->name]);
        $permissions = Permission::whereIn('id', $request->permissions ?? [])->get();
        $role->syncPermissions($permissions);

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        abort_if(!auth()->user()->can('edit role'), 403);

        $groups = $this->getPermissionGroups();
        $permissions = $this->getPermissionModels();

        return view('admin.roles.edit', compact('role', 'groups', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        abort_if(!auth()->user()->can('edit role'), 403);

        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update(['name' => $request->name]);
        $permissions = Permission::whereIn('id', $request->permissions ?? [])->get();
        $role->syncPermissions($permissions);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        abort_if(!auth()->user()->can('delete role'), 403);

        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }

    public function assignUser(Request $request, Role $role)
    {
        abort_if(!auth()->user()->can('edit role'), 403);

        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = \App\Models\User::findOrFail($request->user_id);
        $user->assignRole($role->name);

        return back()->with('success', 'Role assigned to user.');
    }
}
