<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\PermissionImport;
use App\Models\Admin;
use App\Services\RoleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Exports\PermissionExport;

class RoleController extends Controller
{
    protected RoleService $roleService;

    public function __construct(RoleService $roleService)
    {
        $this->roleService = $roleService;
    }
    public function AllRoles()
    {
        $roles = $this->roleService->getAllRoles();
        return view('admin.backend.pages.role.all_roles', compact('roles'));
    }

    //End Method

    public function AddRoles()
    {
        return view('admin.backend.pages.role.add_roles');
    }

    //End Method

    public function StoreRoles(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
        ]);
        $data['guard_name'] = Auth::getDefaultDriver();

        $this->roleService->createRole($data);

        return redirect()->route('all.roles')->with('success', 'Role Created Successfully');
    }

    public function EditRoles($id)
    {
        $roles = $this->roleService->findRoleById($id);
        return view('admin.backend.pages.role.edit_roles', compact('roles'));
    }

    //End Method

    public function UpdateRoles(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:roles,id',
            'name' => 'required|string|max:255',
        ]);

        $this->roleService->updateRole($request->id, $request->only(['name']));

        return redirect()->route('all.roles')->with('success', 'Role Updated Successfully');
    }

    //End Method

    public function DeleteRoles($id)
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

    public function RolePermissionStore(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,id',
            'permission' => 'required|array',
            'permission.*' => 'exists:permissions,id',
        ]);

        $this->roleService->syncPermissions($request->role_id, $request->permission);

        return redirect()->route('all.roles.permission')->with('success', 'Role Permissions Updated Successfully');
    }

    public function AllRolesPermission()
    {
        $roles = $this->roleService->getAllRoles();
        return view('admin.backend.pages.rolesetup.all_roles_permission', compact('roles'));
    }

    public function AdminEditRoles($id)
    {
        $role = $this->roleService->findRoleById($id);
        $permissions = $this->roleService->getAllPermissions();
        $permissionGroups = $this->roleService->getPermissionGroups();

        return view('admin.backend.pages.rolesetup.edit_roles_permission', compact('role', 'permissions', 'permissionGroups'));
    }

    public function AdminRolesUpdate(Request $request, $id)
    {
        $request->validate([
            'permission' => 'nullable|array',
            'permission.*' => 'exists:permissions,id',
        ]);

        $this->roleService->syncPermissions($id, $request->permission ?? []);

        return redirect()->route('all.roles.permission')->with('success', 'Role Permissions Updated Successfully');
    }

    public function AdminDelectRoles($id)
    {
        $this->roleService->deleteRole($id);
        return redirect()->route('all.roles.permission')->with('success', 'Role Deleted Successfully');
    }

}
