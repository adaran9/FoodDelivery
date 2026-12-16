<?php

namespace App\Interfaces;

interface IPermissionService
{
    public function getAllPermissions();

    public function createPermission(array $data);

    public function findPermissionById(int $id);

    public function updatePermission(int $id, array $data);

    public function deletePermission(int $id);
}
