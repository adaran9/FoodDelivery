<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\City;
use App\Models\Menu;
use App\Models\Product;
use App\Services\ProductService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    private ProductService $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }
    public function AllProduct()
    {
        $products = $this->productService->getAllProducts();
        $category = $this->productService->getAllCategories();
        return view('client.backend.product.all_product', compact('products', 'category'));
    }

    public function AddProduct()
    {
        $category = $this->productService->getAllCategories();
        $menu = Menu::all();
        $city = City::all();

        return view('client.backend.product.add_product',  compact( 'category', 'menu', 'city'));
    }

    public function EditProduct(int $id)
    {
        $product = Product::with(['category', 'menu', 'city'])->findOrFail($id);

        $menu = Menu::all();
        $city = City::all();
        $category = Category::all();

        return view('client.backend.product.edit_product', compact('product', 'category', 'menu', 'city'));
    }



    public function store(ProductRequest $request)
    {
        $this->productService->createProduct($request->validated());
        return redirect()->route('all.product')->with('success', 'Product created successfully.');
    }

    public function update(ProductRequest $request, int $id)
    {
        try {
            Log::info('Product Update Request', ['id' => $id, 'data' => $request->validated()]);
            $this->productService->updateProduct($id, $request->validated());
            return redirect()->route('all.product')->with('success', 'Product updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating product', ['error' => $e->getMessage()]);
            return redirect()->route('all.product')->with('error', 'Failed to update product.');
        }
    }

    public function destroy(int $id)
    {
        $this->productService->deleteProduct($id);
        return redirect()->route('all.product')->with('success', 'Product deleted successfully.');
    }

}
