<?php

namespace App\Interfaces;

interface IAdminManageService
{
    public function getAllAdmins();

    public function createAdmin(array $data);

    public function findAdminById(int $id);

    public function updateAdmin(int $id, array $data);

    public function deleteAdmin(int $id);

    public function getAllRoles();
}
