<?php
namespace App\Services;

use App\Interfaces\IPermissionService;
use Spatie\Permission\Models\Permission;

class PermissionService implements IPermissionService
{
    public function getAllPermissions()
    {
        return Permission::all();
    }

    public function createPermission(array $data)
    {
        $data['guard_name'] = 'admin';
        return Permission::create($data);
    }

    public function findPermissionById(int $id)
    {
        return Permission::findOrFail($id);
    }

    public function updatePermission(int $id, array $data)
    {
        $permission = Permission::findOrFail($id);
        $permission->update($data);
    }

    public function deletePermission(int $id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();
    }
}
