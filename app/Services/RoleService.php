<?php

namespace App\Services;

use App\Interfaces\IRoleService;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleService implements IRoleService
{
    public function getAllRoles()
    {
        return Role::all();
    }

    public function createRole(array $data)
    {
        $data['guard_name'] = 'admin';
        return Role::create($data);
    }

    public function findRoleById(int $id)
    {
        return Role::findOrFail($id);
    }

    public function updateRole(int $id, array $data)
    {
        $role = Role::findOrFail($id);
        $role->update($data);
    }

    public function deleteRole(int $id)
    {
        $role = Role::findOrFail($id);
        $role->delete();
    }

    public function syncPermissions(int $roleId, array $permissions)
    {
        $role = Role::findOrFail($roleId);
        // form values are id strings; Spatie treats strings as permission names
        $role->syncPermissions(array_map('intval', $permissions));
    }
    public function getAllPermissions()
    {
        return Permission::all();
    }

    public function getPermissionGroups()
    {
        return Permission::select('group_name')
            ->distinct()
            ->get();
    }
}
