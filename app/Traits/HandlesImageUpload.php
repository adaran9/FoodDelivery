<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;

trait HandlesImageUpload
{
    public function uploadImage($image, $path)
    {
        try {
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path($path), $imageName);

            return $path . $imageName;
        } catch (\Exception $e) {
            Log::error('Error uploading image', ['error' => $e->getMessage()]);
            throw $e;
        }
    }



    public function deleteImage(string $path): void
    {
        if (file_exists(public_path($path))) {
            unlink(public_path($path));
        }
    }
}
