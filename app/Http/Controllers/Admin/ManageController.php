<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use App\Models\Client;
use App\Interfaces\IBannerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use App\Models\Menu;
use App\Models\Product;
use App\Models\City;
use Haruncpi\LaravelIdGenerator\IdGenerator;
use Carbon\Carbon;
use App\Models\Gallery;

class ManageController extends Controller
{
    private IBannerService $bannerService;

    public function __construct(IBannerService $bannerService)
    {
        $this->bannerService = $bannerService;
    }
    public function AllBanner(){
        $banner = $this->bannerService->getAllBanners();
        return view('admin.backend.banner.all_banner', compact('banner'));
    }

    public function storeBanner(BannerRequest $request)
    {
        $this->bannerService->createBanner($request->validated());
        return redirect()->back()->with('success', 'Banner created successfully.');
    }


    public function editBanner($id)
    {
        $banner = $this->bannerService->findBannerById($id);

        if ($banner) {
            $banner->image = asset($banner->image);
        }

        return response()->json($banner);
    }

    public function updateBanner(BannerRequest $request)
    {
        $this->bannerService->updateBanner($request->banner_id, $request->validated());
        return redirect()->route('all.banner')->with('success', 'Banner updated successfully.');
    }

    public function deleteBanner($id)
    {
        $this->bannerService->deleteBanner($id);
        return redirect()->back()->with('success', 'Banner deleted successfully.');
    }

}
