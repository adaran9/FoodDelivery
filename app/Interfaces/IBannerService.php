<?php

namespace App\Interfaces;


use App\Models\Banner;

interface IBannerService
{
    public function getAllBanners();
    public function createBanner(array $data): void;
    public function updateBanner(int $id, array $data): void;
    public function deleteBanner(int $id): void;
    public function findBannerById(int $id): Banner;
}
