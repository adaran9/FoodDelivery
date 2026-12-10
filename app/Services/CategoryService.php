<?php

namespace App\Services;

use App\Interfaces\ICategoryService;
use App\Models\Category;
use App\Traits\HandlesImageUpload;

class CategoryService implements ICategoryService
{
    use HandlesImageUpload;

    public function getAllCategories()
    {
        return Category::latest()->get();
    }

    public function createCategory(array $data)
    {
        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image'], 'upload/category/');
        }

        Category::create($data);
    }

    public function updateCategory(int $id, array $data)
    {
        $category = Category::findOrFail($id);

        if (isset($data['image'])) {
            if (!empty($category->image)) {
                $this->deleteImage($category->image);
            }
            $data['image'] = $this->uploadImage($data['image'], 'upload/category/');
        }

        $category->update($data);
    }

    public function deleteCategory(int $id)
    {
        $category = Category::findOrFail($id);

        if (!empty($category->image)) {
            $this->deleteImage($category->image);
        }

        $category->delete();
    }

    public function findCategoryById(int $id)
    {
        return Category::findOrFail($id);
    }
}
