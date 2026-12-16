<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;

use App\Interfaces\IAdminProductService;
use Illuminate\Support\Facades\Log;

class AdminProductController extends Controller
{
    private IAdminProductService $adminproductService;

    public function __construct(IAdminProductService $adminproductService)
    {
        $this->adminproductService = $adminproductService;
    }
    public function AdminAllProduct()
    {
        $product = $this->adminproductService->getAllProducts();
        return view('admin.backend.product.all_product', compact('product'));
    }

    public function AdminAddProduct()
    {
        $category = $this->adminproductService->getAllCategories();
        $menu = $this->adminproductService->getAllMenus();
        $city = $this->adminproductService->getAllCities();
        $client = $this->adminproductService->getAllClients();

        return view('admin.backend.product.add_product', compact('category', 'menu', 'city', 'client'));
    }

    public function AdminEditProduct(int $id)
    {
        $product = $this->adminproductService->findProductById($id);

        $menu = $this->adminproductService->getAllMenus();
        $city = $this->adminproductService->getAllCities();
        $category = $this->adminproductService->getAllCategories();
        $client = $this->adminproductService->getAllClients();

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
            return redirect()->route('admin.all.product')->with('success', 'Product updated successfully.');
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
