<?php

namespace App\Services;

use App\Interfaces\IMenuService;
use App\Models\Menu;
use App\Traits\HandlesImageUpload;
use Illuminate\Support\Facades\Log;

class MenuService implements IMenuService
{
    use HandlesImageUpload;

    public function getAllMenus(): object
    {
        $clientId = auth('client')->id();
        return Menu::where('client_id', $clientId)->orderByDesc('id')->get();
    }

    public function createMenu(array $data): void
    {
        $data['client_id'] = auth('client')->id();

        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image'], 'upload/menu/');
        }

        Menu::create($data);
    }

    public function updateMenu(int $id, array $data): void
    {
        Log::info('Update Menu Service', ['id' => $id, 'data' => $data]);

        $menu = Menu::findOrFail($id);

        // Șterge imaginea veche doar dacă există și dacă se încarcă o imagine nouă
        if (isset($data['image']) && !empty($menu->image)) {
            $this->deleteImage($menu->image);
            $data['image'] = $this->uploadImage($data['image'], 'upload/menu/');
        }

        // Actualizează în baza de date
        $menu->update($data);
        Log::info('Menu updated successfully', ['id' => $menu->id]);

    }

    public function deleteMenu(int $id): void
    {
        $menu = Menu::findOrFail($id);

        if ($menu->image) {
            $this->deleteImage($menu->image);
        }

        $menu->delete();
    }
    public function findMenuById(int $id)
    {
        return Menu::findOrFail($id);
    }
    public function changeMenuStatus(int $id): void
    {
        $menu = Menu::findOrFail($id);
        $menu->status = !$menu->status;
        $menu->save();
    }

}
