<?php

namespace App\Interfaces;

interface IGalleryService
{
    public function getAllGalleries(): object;
    public function createGallery(array $data): void;
    public function updateGallery(int $id, array $data): void;
    public function deleteGallery(int $id): void;
    public function findGalleryById(int $id): object;
}
