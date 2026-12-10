<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\City;
use App\Models\Client;
use App\Models\Menu;
use App\Models\Product;

use App\Services\AdminProductService;
use Illuminate\Support\Facades\Log;

class AdminProductController extends Controller
{
    private AdminProductService $adminproductService;

    public function __construct(AdminProductService $adminproductService)
    {
        $this->adminproductService = $adminproductService;
    }
    public function AdminAllProduct()
    {
        $product = Product::orderBy('id','desc')->get();
        return view('admin.backend.product.all_product', compact('product'));
    }

    public function AdminAddProduct()
    {
        $category = $this->adminproductService->getAllCategories();
        $menu = Menu::all();
        $city = City::all();
        $client = Client::all(); // Obține lista de clienți

        return view('admin.backend.product.add_product', compact('category', 'menu', 'city', 'client'));
    }

    public function AdminEditProduct(int $id)
    {
        $product = Product::with(['category', 'menu', 'city'])->findOrFail($id);

        $menu = Menu::all();
        $city = City::all();
        $category = Category::all();
        $client = Client::all(); // Obține lista de clienți

        return view('admin.backend.product.edit_product', compact('product', 'category', 'menu', 'city','client'));
    }



    public function AdminStoreProduct(ProductRequest $request)
    {
        $this->adminproductService->createProduct($request->validated());
        return redirect()->route('admin.all.product')->with('success', 'Product created successfully.');
    }

    public function AdminUpdateProduct(ProductRequest $request, int $id)
    {
        try {
            Log::info('Product Update Request', ['id' => $id, 'data' => $request->validated()]);
            $this->adminproductService->updateProduct($id, $request->validated());
            return redirect()->route('admin.all.product')->with('error', 'Failed to update product.');
        } catch (\Exception $e) {
            Log::error('Error updating product', ['error' => $e->getMessage()]);
            return redirect()->route('admin.all.product')->with('error', 'Failed to update product.');
        }
    }

    public function AdminDeleteProduct(int $id)
    {
        $this->adminproductService->deleteProduct($id);
        return redirect()->route('admin.all.product')->with('success', 'Product deleted successfully.');
    }

}
