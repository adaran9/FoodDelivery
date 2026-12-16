<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Interfaces\IRestaurantService;
use App\Interfaces\IWishlistService;

class HomeController extends Controller
{
    private IRestaurantService $restaurantService;
    private IWishlistService $wishlistService;

    public function __construct(IRestaurantService $restaurantService, IWishlistService $wishlistService)
    {
        $this->restaurantService = $restaurantService;
        $this->wishlistService = $wishlistService;
    }

    public function RestaurantDetails(int $id)
    {
        return view('frontend.details_page', $this->restaurantService->getRestaurantDetails($id));
    }

    public function AddWishList(int $id)
    {
        return response()->json($this->wishlistService->addToWishlist($id));
    }

    public function AllWishlist()
    {
        $wishlist = $this->wishlistService->getUserWishlist();
        return view('frontend.dashboard.all_wishlist', compact('wishlist'));
    }

    public function RemoveWishlist(int $id)
    {
        $this->wishlistService->removeFromWishlist($id);

        return redirect()->back()->with([
            'message' => 'Wishlist Deleted Successfully',
            'alert-type' => 'success',
        ]);
    }
}
