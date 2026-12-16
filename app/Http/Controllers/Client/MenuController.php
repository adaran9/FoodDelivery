<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\MenuRequest;
use App\Interfaces\IMenuService;
use Illuminate\Http\JsonResponse;

class MenuController extends Controller
{
    private IMenuService $menuService;

    public function __construct(IMenuService $menuService)
    {
        $this->menuService = $menuService;
    }
    public function AllMenu()
    {
        $menu = $this->menuService->getAllMenus();
        return view('client.backend.menu.all_menu', compact('menu'));
    }
    public function AddMenu()
    {
        return view('client.backend.menu.add_menu');
    }


    public function store(MenuRequest $request)
    {
        $this->menuService->createMenu($request->validated());
        return redirect()->route('all.menu')->with('success', 'Menu created successfully.');
    }

    public function update(MenuRequest $request, int $id)
    {
        \Log::info('Update Menu Request', ['id' => $id, 'data' => $request->validated()]);
        try {
            $this->menuService->updateMenu($id, $request->validated());
            return redirect()->route('all.menu')->with('success', 'Menu updated successfully.');
        } catch (\Exception $e) {
            \Log::error('Error updating menu', ['error' => $e->getMessage()]);
            return redirect()->route('all.menu')->with('error', 'Failed to update menu.');
        }
    }
    public function EditMenu(int $id)
    {
        $menu = $this->menuService->findMenuById($id);
        return view('client.backend.menu.edit_menu', compact('menu'));
    }

    public function destroy(int $id)
    {
        $this->menuService->deleteMenu($id);
        return redirect()->back()->with('success', 'Menu deleted successfully.');
    }
    public function ChangeStatus(int $id)
    {
        $this->menuService->changeMenuStatus($id);
        return redirect()->back()->with('success', 'Menu status changed successfully.');
    }

}
