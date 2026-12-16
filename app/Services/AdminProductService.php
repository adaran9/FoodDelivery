<?php

namespace App\Services;

use App\Interfaces\IAdminProductService;
use App\Models\Category;
use App\Models\City;
use App\Models\Client;
use App\Models\Menu;
use App\Models\Product;
use App\Traits\HandlesImageUpload;
use Illuminate\Support\Facades\Log;

class AdminProductService implements IAdminProductService
{
    use HandlesImageUpload;

    public function getAllProducts(): object
    {
        return Product::with(['category', 'city', 'menu'])->orderByDesc('id')->get();
    }

    public function createProduct(array $data): void
    {
        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image'], 'upload/product/');
        }
        $data['slug'] = strtolower(str_replace(' ', '-', $data['name']));
        Product::create($data);
    }

    public function updateProduct(int $id, array $data): void
    {
        Log::info('Update Product Service', ['id' => $id, 'data' => $data]);
        $product = Product::findOrFail($id);

        if (isset($data['image'])) {
            if ($product->image) {
                $this->deleteImage($product->image); // Șterge imaginea veche
            }

            $data['image'] = $this->uploadImage($data['image'], 'upload/product/');
        }

        // Actualizează produsul
        $product->update($data);
        Log::info('Product updated successfully', ['id' => $product->id]);

    }

    public function deleteProduct(int $id): void
    {
        $product = Product::findOrFail($id);

        if ($product->image) {
            $this->deleteImage($product->image);
        }

        $product->delete();
    }

    public function findProductById(int $id)
    {
        return Product::with(['category', 'menu', 'city'])->findOrFail($id);
    }
    public function getAllCategories()
    {
        return Category::all();
    }
    public function getAllMenus()
    {
        return Menu::all();
    }

    public function getAllCities()
    {
        return City::all();
    }

    public function getAllClients()
    {
        return Client::all();
    }
}
