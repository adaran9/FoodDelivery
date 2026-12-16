<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PermissionExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionImportRequest;
use App\Http\Requests\PermissionRequest;
use App\Imports\PermissionImport;
use App\Interfaces\IPermissionService;
use Maatwebsite\Excel\Facades\Excel;

class PermissionController extends Controller
{
    protected IPermissionService $permissionService;

    public function __construct(IPermissionService $permissionService)
    {
        $this->permissionService = $permissionService;
    }

    public function AllPermission()
    {
        $permissions = $this->permissionService->getAllPermissions();
        return view('admin.backend.pages.permission.all_permission', compact('permissions'));
    }

    public function AddPermission()
    {
        return view('admin.backend.pages.permission.add_permission');
    }

    public function StorePermission(PermissionRequest $request)
    {
        $this->permissionService->createPermission($request->safe()->only(['name', 'group_name']));

        return redirect()->route('all.permission')->with('success', 'Permission Created Successfully');
    }

    public function EditPermission(int $id)
    {
        $permission = $this->permissionService->findPermissionById($id);
        return view('admin.backend.pages.permission.edit_permission', compact('permission'));
    }

    public function UpdatePermission(PermissionRequest $request)
    {
        $this->permissionService->updatePermission($request->validated('id'), $request->safe()->only(['name', 'group_name']));

        return redirect()->route('all.permission')->with('success', 'Permission Updated Successfully');
    }

    public function DeletePermission(int $id)
    {
        $this->permissionService->deletePermission($id);
        return redirect()->route('all.permission')->with('success', 'Permission Deleted Successfully');
    }

    public function ImportPermission()
    {
        return view('admin.backend.pages.permission.import_permission');
    }

    public function Export()
    {
        return Excel::download(new PermissionExport, 'permission.xlsx');
    }

    public function Import(PermissionImportRequest $request)
    {
        Excel::import(new PermissionImport, $request->file('import_file'));

        return redirect()->route('all.permission')->with('success', 'Permissions Imported Successfully');
    }
}
