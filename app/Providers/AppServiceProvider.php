<?php

namespace App\Providers;

use App\Interfaces\{IAdminAuthService, IGalleryService, IMenuService, IProductService, IProfileService, IUserService};
use App\Services\{AdminAuthService, GalleryService, MenuService, ProductService, ProfileService, UserService};
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IAdminAuthService::class, AdminAuthService::class);
        $this->app->bind(IUserService::class, UserService::class);
        $this->app->bind(IProfileService::class, ProfileService::class);
        $this->app->bind(IMenuService::class, MenuService::class);
        $this->app->bind(IMenuService::class, MenuService::class);
        $this->app->bind(IProductService::class, ProductService::class);
        $this->app->bind(IGalleryService::class, GalleryService::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
