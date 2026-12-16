<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Interfaces\IRestaurantService;
use Illuminate\Http\Request;

class FilterController extends Controller
{
    private IRestaurantService $restaurantService;

    public function __construct(IRestaurantService $restaurantService)
    {
        $this->restaurantService = $restaurantService;
    }

    public function ListRestaurant()
    {
        $products = $this->restaurantService->getAllProducts();
        return view('frontend.list_restaurant', compact('products'));
    }

    public function FilterProducts(Request $request)
    {
        $filterProducts = $this->restaurantService->filterProducts(
            (array) $request->input('categorys') ?: null,
            (array) $request->input('menus') ?: null,
            (array) $request->input('citys') ?: null,
        );

        return view('frontend.product_list', compact('filterProducts'))->render();
    }
}
