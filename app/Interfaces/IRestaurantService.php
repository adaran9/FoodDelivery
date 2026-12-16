<?php

namespace App\Interfaces;

interface IRestaurantService
{
    /** All data the restaurant details page needs. */
    public function getRestaurantDetails(int $clientId): array;

    public function getAllProducts();

    public function filterProducts(?array $categoryIds, ?array $menuIds, ?array $cityIds);
}
