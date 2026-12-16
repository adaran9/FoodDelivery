<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RolePermissionRequest;
use App\Http\Requests\RoleRequest;
use App\Interfaces\IRoleService;

class RoleController extends Controller
{
    protected IRoleService $roleService;

    public function __construct(IRoleService $roleService)
    {
        $this->roleService = $roleService;
    }

    public function AllRoles()
    {
        $roles = $this->roleService->getAllRoles();
        return view('admin.backend.pages.role.all_roles', compact('roles'));
    }

    public function AddRoles()
    {
        return view('admin.backend.pages.role.add_roles');
    }

    public function StoreRoles(RoleRequest $request)
    {
        $this->roleService->createRole($request->safe()->only(['name']));

        return redirect()->route('all.roles')->with('success', 'Role Created Successfully');
    }

    public function EditRoles(int $id)
    {
        $roles = $this->roleService->findRoleById($id);
        return view('admin.backend.pages.role.edit_roles', compact('roles'));
    }

    public function UpdateRoles(RoleRequest $request)
    {
        $this->roleService->updateRole($request->validated('id'), $request->safe()->only(['name']));

        return redirect()->route('all.roles')->with('success', 'Role Updated Successfully');
    }

    public function DeleteRoles(int $id)
    {
        $this->roleService->deleteRole($id);
        return redirect()->route('all.roles')->with('success', 'Role Deleted Successfully');
    }

    public function AddRolesPermission()
    {
        $roles = $this->roleService->getAllRoles();
        $permissions = $this->roleService->getAllPermissions();
        $permission_groups = $this->roleService->getPermissionGroups();
        return view('admin.backend.pages.rolesetup.add_roles_permission', compact('roles', 'permissions', 'permission_groups'));
    }

    public function RolePermissionStore(RolePermissionRequest $request)
    {
        $this->roleService->syncPermissions($request->validated('role_id'), $request->validated('permission'));

        return redirect()->route('all.roles.permission')->with('success', 'Role Permissions Updated Successfully');
    }

    public function AllRolesPermission()
    {
        $roles = $this->roleService->getAllRoles();
        return view('admin.backend.pages.rolesetup.all_roles_permission', compact('roles'));
    }

    public function AdminEditRoles(int $id)
    {
        $role = $this->roleService->findRoleById($id);
        $permissions = $this->roleService->getAllPermissions();
        $permission_groups = $this->roleService->getPermissionGroups();

        return view('admin.backend.pages.rolesetup.edit_roles_permission', compact('role', 'permissions', 'permission_groups'));
    }

    public function AdminRolesUpdate(RolePermissionRequest $request, int $id)
    {
        $this->roleService->syncPermissions($id, $request->validated('permission') ?? []);

        return redirect()->route('all.roles.permission')->with('success', 'Role Permissions Updated Successfully');
    }

    public function AdminDeleteRoles(int $id)
    {
        $this->roleService->deleteRole($id);
        return redirect()->route('all.roles.permission')->with('success', 'Role Deleted Successfully');
    }
}
