<?php

namespace App\Services;

use App\Interfaces\IAdminManageService;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminManageService implements IAdminManageService
{
    public function getAllAdmins()
    {
        return Admin::latest()->get();
    }

    public function createAdmin(array $data)
    {
        $admin = Admin::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'password' => Hash::make($data['password']),
            // the `role` column marks the account type; permissions come from the Spatie role below
            'role' => 'admin',
            'status' => '1',
        ]);

        $admin->assignRole(Role::findOrFail($data['roles'])->name);

        return $admin;
    }

    public function findAdminById(int $id)
    {
        return Admin::findOrFail($id);
    }

    public function updateAdmin(int $id, array $data)
    {
        $admin = Admin::findOrFail($id);

        $admin->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? $admin->phone,
            'address' => $data['address'] ?? $admin->address,
        ]);

        $admin->syncRoles([Role::findOrFail($data['roles'])->name]);
    }

    public function deleteAdmin(int $id)
    {
        Admin::findOrFail($id)->delete();
    }

    public function getAllRoles()
    {
        return Role::all();
    }
}
