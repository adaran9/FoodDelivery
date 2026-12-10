<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\PermissionImport;
use App\Exports\PermissionExport;

class PermissionController extends Controller
{
    protected PermissionService $permissionService;

    public function __construct(PermissionService $permissionService)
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

    public function StorePermission(Request $request)
    {

       $data = $request->validate([
            'name' => 'required|string|max:255',
            'group_name' => 'required|string|max:255',
        ]);
        $data['guard_name'] = Auth::getDefaultDriver();
        $this->permissionService->createPermission($data);

        return redirect()->route('all.permission')->with('success', 'Permission Created Successfully');
    }

    public function EditPermission($id)
    {
        $permission = $this->permissionService->findPermissionById($id);
        return view('admin.backend.pages.permission.edit_permission', compact('permission'));
    }

    public function UpdatePermission(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:permissions,id',
            'name' => 'required|string|max:255',
            'group_name' => 'required|string|max:255',
        ]);

        $this->permissionService->updatePermission($request->id, $request->only(['name', 'group_name']));

        return redirect()->route('all.permission')->with('success', 'Permission Updated Successfully');
    }

    public function DeletePermission($id)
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

    public function Import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new PermissionImport, $request->file('import_file'));

        return redirect()->route('all.permission')->with('success', 'Permissions Imported Successfully');
    }
}
