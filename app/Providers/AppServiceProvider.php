<?php

namespace App\Providers;

use App\Interfaces;
use App\Services;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /** Every controller depends on an interface; this is where each one gets its implementation. */
    public array $bindings = [
        Interfaces\IAdminAuthService::class => Services\AdminAuthService::class,
        Interfaces\IAdminManageService::class => Services\AdminManageService::class,
        Interfaces\IAdminProductService::class => Services\AdminProductService::class,
        Interfaces\IAdminRestaurantService::class => Services\AdminRestaurantService::class,
        Interfaces\IBannerService::class => Services\BannerService::class,
        Interfaces\ICartService::class => Services\CartService::class,
        Interfaces\ICategoryService::class => Services\CategoryService::class,
        Interfaces\ICityService::class => Services\CityService::class,
        Interfaces\IClientService::class => Services\ClientService::class,
        Interfaces\ICouponService::class => Services\CouponService::class,
        Interfaces\IGalleryService::class => Services\GalleryService::class,
        Interfaces\IManageOrderService::class => Services\ManageOrderService::class,
        Interfaces\IMenuService::class => Services\MenuService::class,
        Interfaces\IOrderService::class => Services\OrderService::class,
        Interfaces\IPermissionService::class => Services\PermissionService::class,
        Interfaces\IProductService::class => Services\ProductService::class,
        Interfaces\IProfileService::class => Services\ProfileService::class,
        Interfaces\IReportService::class => Services\ReportService::class,
        Interfaces\IRestaurantService::class => Services\RestaurantService::class,
        Interfaces\IReviewService::class => Services\ReviewService::class,
        Interfaces\IRoleService::class => Services\RoleService::class,
        Interfaces\IUserService::class => Services\UserService::class,
        Interfaces\IWishlistService::class => Services\WishlistService::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        //
    }
}
