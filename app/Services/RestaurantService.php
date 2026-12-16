<?php

namespace App\Services;

use App\Interfaces\IRestaurantService;
use App\Models\Client;
use App\Models\Gallery;
use App\Models\Menu;
use App\Models\Product;
use App\Models\Review;

class RestaurantService implements IRestaurantService
{
    public function getRestaurantDetails(int $clientId): array
    {
        $client = Client::findOrFail($clientId);
        $menus = Menu::where('client_id', $client->id)->get()
            ->filter(fn ($menu) => $menu->products->isNotEmpty());
        $gallerys = Gallery::where('client_id', $client->id)->get();
        $reviews = Review::where('client_id', $client->id)->where('status', 1)->get();

        $totalReviews = $reviews->count();
        $roundedAverageRating = round($totalReviews > 0 ? $reviews->sum('rating') / $totalReviews : 0, 1);

        $ratingCounts = [];
        foreach ([5, 4, 3, 2, 1] as $stars) {
            $ratingCounts[(string) $stars] = $reviews->where('rating', $stars)->count();
        }
        $ratingPercentages = array_map(
            fn ($count) => $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0,
            $ratingCounts
        );

        return compact('client', 'menus', 'gallerys', 'reviews', 'roundedAverageRating', 'totalReviews', 'ratingCounts', 'ratingPercentages');
    }

    public function getAllProducts()
    {
        return Product::all();
    }

    public function filterProducts(?array $categoryIds, ?array $menuIds, ?array $cityIds)
    {
        return Product::query()
            ->when($categoryIds, fn ($q) => $q->whereIn('category_id', $categoryIds))
            ->when($menuIds, fn ($q) => $q->whereIn('menu_id', $menuIds))
            ->when($cityIds, fn ($q) => $q->whereIn('city_id', $cityIds))
            ->get();
    }
}
