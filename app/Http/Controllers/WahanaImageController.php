<?php

namespace App\Http\Controllers;

use App\Models\wahana;
use App\Models\WahanaImage;
use App\Services\WahanaImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WahanaImageController extends Controller
{
    protected $imageService;

    public function __construct(WahanaImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function store(Request $request, $wahanaId)
    {
        $request->validate([
            'images' => ['nullable', 'array'],
            'images.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'images.*.image' => 'File harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap foto maksimal 2 MB.',
        ]);

        $wahana = wahana::findOrFail($wahanaId);

        if (!$request->hasFile('images')) {
            return back()->with('success', 'Tidak ada foto baru yang diunggah.');
        }

        try {
            $this->imageService->storeImages(
                $wahana,
                $request->file('images')
            );
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'images' => 'Terjadi kesalahan saat menyimpan foto. Silakan coba lagi.',
            ]);
        }

        return back()->with('success', 'Foto wahana berhasil diunggah.');
    }

    public function destroy($wahanaId, $imageId)
    {
        $wahana = wahana::findOrFail($wahanaId);
        $image = $wahana->images()->findOrFail($imageId);

        $this->imageService->deleteImage($image);

        return back()->with('success', 'Foto wahana berhasil dihapus.');
    }
}
