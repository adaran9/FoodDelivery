<?php

namespace App\Services;

use App\Interfaces\IWishlistService;
use App\Models\Wishlist;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class WishlistService implements IWishlistService
{
    public function addToWishlist(int $clientId): array
    {
        if (!Auth::check()) {
            return ['error' => 'First Login Your Account'];
        }

        $exists = Wishlist::where('user_id', Auth::id())->where('client_id', $clientId)->exists();
        if ($exists) {
            return ['error' => 'This product has already on your wishlist'];
        }

        Wishlist::insert([
            'user_id' => Auth::id(),
            'client_id' => $clientId,
            'created_at' => Carbon::now(),
        ]);

        return ['success' => 'Your Wishlist Addedd Successfully'];
    }

    public function getUserWishlist()
    {
        return Wishlist::where('user_id', Auth::id())->get();
    }

    public function removeFromWishlist(int $id): void
    {
        Wishlist::where('user_id', Auth::id())->findOrFail($id)->delete();
    }
}
