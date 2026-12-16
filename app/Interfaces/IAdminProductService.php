<?php

namespace App\Interfaces;

interface IAdminProductService
{
    public function getAllProducts(): object;

    public function createProduct(array $data): void;

    public function updateProduct(int $id, array $data): void;
     public function deleteProduct(int $id): void;

    public function findProductById(int $id);
    public function getAllCategories();
    public function getAllMenus();

    public function getAllCities();

    public function getAllClients();

}
