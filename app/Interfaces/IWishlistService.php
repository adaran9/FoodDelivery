<?php

namespace App\Interfaces;

interface IWishlistService
{
    /** Returns the JSON payload the details page expects. */
    public function addToWishlist(int $clientId): array;

    public function getUserWishlist();

    public function removeFromWishlist(int $id): void;
}
