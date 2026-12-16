<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminManageRequest;
use App\Interfaces\IAdminManageService;

class AdminManageController extends Controller
{
    protected IAdminManageService $adminService;

    public function __construct(IAdminManageService $adminService)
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

    public function AdminStore(AdminManageRequest $request)
    {
        $this->adminService->createAdmin($request->validated());

        return redirect()->route('all.admin')->with('success', 'Admin Created Successfully');
    }

    public function Editadmin(int $id)
    {
        $admin = $this->adminService->findAdminById($id);
        $roles = $this->adminService->getAllRoles();

        return view('admin.backend.pages.admin.edit_admin', compact('admin', 'roles'));
    }

    public function AdminUpdate(AdminManageRequest $request, int $id)
    {
        $this->adminService->updateAdmin($id, $request->validated());

        return redirect()->route('all.admin')->with('success', 'Admin Updated Successfully');
    }

    public function DeleteAdmin(int $id)
    {
        $this->adminService->deleteAdmin($id);
        return redirect()->route('all.admin')->with('success', 'Admin Deleted Successfully');
    }
}
