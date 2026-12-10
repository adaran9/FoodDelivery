<?php

namespace App\Services;

use App\Interfaces\IGalleryService;
use App\Models\Gallery;
use App\Traits\HandlesImageUpload;
use Illuminate\Support\Facades\Log;

class GalleryService implements IGalleryService
{
    use HandlesImageUpload;

    public function getAllGalleries(): object
    {
        $clientId = auth('client')->id();
        return Gallery::where('client_id', $clientId)->orderByDesc('id')->get();
    }

    public function createGallery(array $data): void
    {
        $clientId = auth('client')->id();

        if (isset($data['gallery_img']) && is_array($data['gallery_img'])) {
            foreach ($data['gallery_img'] as $image) {
                try {
                    Log::info('Processing Image', ['image_name' => $image->getClientOriginalName()]);

                    $path = $this->uploadImage($image, 'upload/gallery/');

                    Log::info('Image Uploaded Successfully', ['path' => $path]);

                    Gallery::create([
                        'client_id' => $clientId,
                        'gallery_img' => $path,
                    ]);
                } catch (\Exception $e) {
                    Log::error('Error Processing Image', ['error' => $e->getMessage()]);
                    throw $e; // Aruncăm excepția pentru a fi capturată în controller
                }
            }
        } else {
            Log::warning('No images found in the request');
        }
    }


    public function updateGallery(int $id, array $data): void
    {
        $gallery = Gallery::findOrFail($id);

        Log::info('Gallery Update Service', ['id' => $id, 'existing_image' => $gallery->gallery_img]);

        // Șterge imaginea veche dacă există și se încarcă o imagine nouă
        if (isset($data['gallery_img'])) {
            if (!empty($gallery->gallery_img)) {
                $this->deleteImage($gallery->gallery_img); // Șterge imaginea veche
                Log::info('Deleted old image', ['path' => $gallery->gallery_img]);
            }

            // Încarcă noua imagine
            $data['gallery_img'] = $this->uploadImage($data['gallery_img'], 'upload/gallery/');
            Log::info('Uploaded new image', ['path' => $data['gallery_img']]);
        }

        // Actualizează datele în baza de date
        $gallery->update($data);
        Log::info('Gallery updated successfully', ['id' => $gallery->id]);

    }


    public function deleteGallery(int $id): void
    {
        $gallery = Gallery::findOrFail($id);

        if ($gallery->gallery_img) {
            $this->deleteImage($gallery->gallery_img);
        }

        $gallery->delete();
    }

    public function findGalleryById(int $id): object
    {
        return Gallery::findOrFail($id);

    }
}
