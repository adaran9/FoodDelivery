<?php

namespace App\Services;

use App\Interfaces\ICartService;
use App\Models\Coupon;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class CartService implements ICartService
{
    public function addToCart(int $productId): void
    {
        // the discount is computed for the old cart, so it no longer applies
        Session::forget('coupon');

        $product = Product::findOrFail($productId);
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity']++;
        } else {
            $cart[$productId] = [
                'id' => $productId,
                'name' => $product->name,
                'image' => $product->image,
                'price' => $product->discount_price ?? $product->price,
                'client_id' => $product->client_id,
                'quantity' => 1,
            ];
        }

        Session::put('cart', $cart);
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $quantity;
            Session::put('cart', $cart);
        }
    }

    public function removeFromCart(int $productId): void
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }
    }

    public function applyCoupon(?string $couponName): array
    {
        $coupon = Coupon::where('coupon_name', $couponName)
            ->where('validity', '>=', Carbon::now()->format('Y-m-d'))
            ->first();

        if (!$coupon) {
            return ['error' => 'Invalid Coupon'];
        }

        $cart = $this->getCart();
        $totalAmount = 0;
        $clientIds = [];

        foreach ($cart as $item) {
            $totalAmount += $item['price'] * $item['quantity'];
            // read the owner from the DB, not from the session copy
            $clientIds[] = Product::findOrFail($item['id'])->client_id;
        }

        if (count(array_unique($clientIds)) !== 1) {
            return ['error' => 'This Coupon for one of the selected Restrurant'];
        }

        if ($coupon->client_id != $clientIds[0]) {
            return ['error' => 'This Coupon Not Valid for this Restrurant'];
        }

        Session::put('coupon', [
            'coupon_name' => $coupon->coupon_name,
            'discount' => $coupon->discount,
            'discount_amount' => $totalAmount - ($totalAmount * $coupon->discount / 100),
        ]);

        return [
            'validity' => true,
            'success' => 'Coupon Applied Successfully',
            'couponData' => Session::get('coupon'),
        ];
    }

    public function removeCoupon(): void
    {
        Session::forget('coupon');
    }

    public function getCart(): array
    {
        return Session::get('cart', []);
    }

    public function hasItems(): bool
    {
        return array_sum(array_column($this->getCart(), 'price')) > 0;
    }
}
