<?php

namespace App\Interfaces;

interface IProductService
{
    public function getAllProducts(): object;

    public function createProduct(array $data): void;

    public function updateProduct(int $id, array $data): void;
     public function deleteProduct(int $id): void;

}
