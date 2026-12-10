<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\CityRequest;
use App\Models\City;
use App\Services\CategoryService;
use App\Services\CityService;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    private CategoryService $categoryService;
    private CityService $cityService;

    public function __construct(CategoryService $categoryService, CityService $cityService)
    {
        $this->categoryService = $categoryService;
        $this->cityService = $cityService;
    }

    public function AllCategory()
    {
        $category = $this->categoryService->getAllCategories();
        return view('admin.backend.category.all_category', compact('category'));
    }

    public function AddCategory()
    {
        return view('admin.backend.category.add_category');
    }

    public function StoreCategory(CategoryRequest $request)
    {
        try {
            $this->categoryService->createCategory($request->validated());
            return redirect()->route('all.category')->with('success', 'Category inserted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('all.category')->with('error', 'Failed to insert category.');
        }
    }

    public function EditCategory(int $id)
    {
        $category = $this->categoryService->findCategoryById($id);
        return view('admin.backend.category.edit_category', compact('category'));
    }

    public function UpdateCategory(CategoryRequest $request, int $id)
    {
        try {
            $this->categoryService->updateCategory($id, $request->validated());
            return redirect()->route('all.category')->with('success', 'Category updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('all.category')->with('error', 'Failed to update category.');
        }
    }

    public function DeleteCategory(int $id)
    {
        try {
            $this->categoryService->deleteCategory($id);
            return redirect()->route('all.category')->with('success', 'Category deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('all.category')->with('error', 'Failed to delete category.');
        }
    }

    public function AllCity()
    {
        $city = $this->cityService->getAllCities();
        return view('admin.backend.city.all_city', compact('city'));
    }

    public function StoreCity(CityRequest $request)
    {
        try {
            $this->cityService->createCity($request->validated());
            return redirect()->back()->with('success', 'City inserted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to insert city.');
        }
    }

    //PROBLEMA
    public function EditCity(int $id)
    {
        try {
            $city = City::findOrFail($id);
            return response()->json($city); // Răspunde cu datele găsite
        } catch (\Exception $e) {
            Log::error("City not found: " . $e->getMessage());
            return response()->json(['error' => 'City not found'], 404);        }
    }

    //PROBLEMA

    public function UpdateCity(CityRequest $request, $id)
    {
        Log::info("Received update request for City ID: $id"); // Log pentru debugging

        try {
            $city = City::findOrFail($id);
            $city->update([
                'city_name' => $request->city_name,
                'city_slug' => strtolower(str_replace(' ', '-', $request->city_name)),
            ]);

            return redirect()->back()->with('success', 'City updated successfully.');
        } catch (\Exception $e) {
            Log::error($e->getMessage()); // Debugging în loguri
            return redirect()->back()->with('error', 'Failed to update city.');
        }
    }



    public function DeleteCity(int $id)
    {
        try {
            $this->cityService->deleteCity($id);
            return redirect()->back()->with('success', 'City deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete city.');
        }
    }
}
