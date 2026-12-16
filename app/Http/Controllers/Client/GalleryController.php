<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\GalleryRequest;
use App\Interfaces\IGalleryService;
use Illuminate\Support\Facades\Log;

class GalleryController extends Controller
{
    private IGalleryService $galleryService;

    public function __construct(IGalleryService $galleryService)
    {
        $this->galleryService = $galleryService;
    }

    public function AllGallery()
    {
        $gallery = $this->galleryService->getAllGalleries();
        return view('client.backend.gallery.all_gallery', compact('gallery'));
    }

    public function AddGallery()
    {
        return view('client.backend.gallery.add_gallery');
    }

    public function EditGallery(int $id)
    {
        $gallery = $this->galleryService->findGalleryById($id);
        return view('client.backend.gallery.edit_gallery', compact('gallery'));
    }

    public function store(GalleryRequest $request)
    {
        try {
            Log::info('Gallery Store Request Received', ['data' => $request->all()]);

            $this->galleryService->createGallery($request->validated());

            Log::info('Gallery Store Request Processed Successfully');
            return redirect()->route('all.gallery')->with('success', 'Gallery created successfully.');
        } catch (\Exception $e) {
            Log::error('Error storing gallery', ['error' => $e->getMessage()]);
            return redirect()->route('add.gallery')->with('error', 'Failed to create gallery.');
        }
    }

    public function update(GalleryRequest $request, int $id)
    {
        try {
            Log::info('Gallery Update Request', ['id' => $id, 'data' => $request->validated()]);

            $this->galleryService->updateGallery($id, $request->validated());

            return redirect()->route('all.gallery')->with('success', 'Gallery updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating gallery', ['error' => $e->getMessage()]);
            return redirect()->route('all.gallery')->with('error', 'Failed to update gallery.');
        }
    }

    public function destroy(int $id)
    {
        $this->galleryService->deleteGallery($id);
        return redirect()->route('all.gallery')->with('success', 'Gallery created successfully.');
    }
}
