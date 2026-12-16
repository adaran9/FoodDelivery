<?php

namespace App\Interfaces;

interface ICartService
{
    public function addToCart(int $productId): void;

    public function updateQuantity(int $productId, int $quantity): void;

    public function removeFromCart(int $productId): void;

    /** Returns the JSON payload the checkout page expects. */
    public function applyCoupon(?string $couponName): array;

    public function removeCoupon(): void;

    public function getCart(): array;

    public function hasItems(): bool;
}
