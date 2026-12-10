<?php

namespace App\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ICouponService
{
    public function getAllCoupons();

    public function createCoupon(array $data): void;

    public function findCouponById(int $id);

    public function updateCoupon(int $id, array $data): void;

    public function deleteCoupon(int $id): void;
}
