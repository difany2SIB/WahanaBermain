<?php

namespace App\Services;

use App\Models\wahana;
use App\Models\WahanaImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

class WahanaImageService
{
    public function storeImages(wahana $wahana, array $files): void
    {
        $savedPaths = [];

        try {
            foreach ($files as $file) {
                if (!$file instanceof UploadedFile) {
                    continue;
                }

                $path = $file->store('wahana-images', 'public');

                if (!$path) {
                    throw new \RuntimeException('Gagal menyimpan foto wahana.');
                }

                $savedPaths[] = $path;

                $wahana->images()->create([
                    'image_path' => $path,
                ]);
            }
        } catch (Throwable $e) {
            if (!empty($savedPaths)) {
                WahanaImage::whereIn('image_path', $savedPaths)->delete();

                foreach ($savedPaths as $path) {
                    Storage::disk('public')->delete($path);
                }
            }

            throw $e;
        }
    }

    public function deleteImage(WahanaImage $image): void
    {
        Storage::disk('public')->delete($image->image_path);

        $image->delete();
    }

    public function deleteAllImages(wahana $wahana): void
    {
        foreach ($wahana->images as $image) {
            $this->deleteImage($image);
        }
    }
}
