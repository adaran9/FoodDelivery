<?php

namespace App\Interfaces;


interface ICategoryService
{
    public function getAllCategories();
    public function createCategory(array $data);
    public function updateCategory(int $id, array $data);
    public function deleteCategory(int $id);
    public function findCategoryById(int $id);
}
