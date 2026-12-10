<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminManageService;
use Illuminate\Http\Request;

class AdminManageController extends Controller
{
    protected AdminManageService $adminService;

    public function __construct(AdminManageService $adminService)
    {
        $this->adminService = $adminService;
    }

    public function AllAdmin()
    {
        $alladmin = $this->adminService->getAllAdmins();
        return view('admin.backend.pages.admin.all_admin', compact('alladmin'));
    }

    public function AddAdmin()
    {
        $roles = $this->adminService->getAllRoles();
        return view('admin.backend.pages.admin.add_admin', compact('roles'));
    }

    public function AdminStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|exists:role,id',
        ]);

        $this->adminService->createAdmin($request->all());

        return redirect()->route('all.admin')->with('success', 'Admin Created Successfully');
    }

    public function Editadmin($id)
    {
        $admin = $this->adminService->findAdminById($id);
        $roles = $this->adminService->getAllRoles();

        return view('admin.backend.pages.admin.edit_admin', compact('admin', 'roles'));
    }

    public function AdminUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'role' => 'required|exists:role,id',
        ]);
        $data = $request->only(['name', 'email', 'role']);
        $this->adminService->updateAdmin($id, $request->all());

        return redirect()->route('all.admin')->with('success', 'Admin Updated Successfully');
    }

    public function DeleteAdmin($id)
    {
        $this->adminService->deleteAdmin($id);
        return redirect()->route('all.admin')->with('success', 'Admin Deleted Successfully');
    }
}
