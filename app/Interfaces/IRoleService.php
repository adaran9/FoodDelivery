<?php

namespace App\Interfaces;

interface IRoleService
{
    public function getAllRoles();

    public function createRole(array $data);

    public function findRoleById(int $id);

    public function updateRole(int $id, array $data);

    public function deleteRole(int $id);

    public function syncPermissions(int $roleId, array $permissions);

    public function getAllPermissions();

    public function getPermissionGroups();
}
