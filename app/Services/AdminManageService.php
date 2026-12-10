<?php

namespace App\Services;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminManageService
{
    public function getAllAdmins()
    {
        return Admin::latest()->get();
    }

    public function createAdmin(array $data)
    {
        $admin = new Admin();
        $admin->fill($data);
        $admin->password = Hash::make($data['password']);
        $admin->save();

        if (!empty($data['role'])) {
            $role = Role::find($data['role']);
            if ($role) {
                $admin->assignRole($role->name);
            }
        }

        return $admin;    }

    public function findAdminById(int $id)
    {
        return Admin::findOrFail($id);
    }

    public function updateAdmin(int $id, array $data)
    {
        $admin = Admin::findOrFail($id);

        $admin->name = $data['name'];
        $admin->email = $data['email'];
        $admin->save();

        $role = Role::find($data['role']); // Obține rolul actualizat
        if ($role) {
            $admin->roles()->detach(); // Înlătură rolurile existente
            $admin->assignRole($role->name); // Asociază noul rol
        }
    }

    public function deleteAdmin(int $id)
    {
        $admin = Admin::findOrFail($id);
        $admin->delete();
    }
    public function getAllRoles()
    {
        return Role::all();
    }
}
