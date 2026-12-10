<?php

namespace App\Services;

use App\Interfaces\IBannerService;
use App\Models\Banner;
use App\Traits\HandlesImageUpload;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class BannerService implements IBannerService
{
    use HandlesImageUpload;

    public function getAllBanners()
    {
        return Banner::latest()->get();
    }

    public function createBanner(array $data): void
    {
        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image'], 'upload/banner/');
        }
        Banner::create($data);
    }

    public function updateBanner(int $id, array $data): void
    {
        $banner = Banner::findOrFail($id);

        if (isset($data['image'])) {
            if (File::exists(public_path($banner->image))) {
                File::delete(public_path($banner->image));
            }
            $data['image'] = $this->uploadImage($data['image'], 'upload/banner/');
        }

        $banner->update($data);
    }



    public function deleteBanner(int $id): void
    {
        $banner = Banner::findOrFail($id);

        // Șterge imaginea
        if (File::exists(public_path($banner->image))) {
            File::delete(public_path($banner->image));
        }

        $banner->delete();
    }

    public function findBannerById(int $id): Banner
    {
        return Banner::findOrFail($id);
    }
}
