<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class ImageUploadHelper
{
    /**
     * Mengonversi UploadedFile ke WebP dan menyimpannya ke storage.
     *
     * @param  UploadedFile  $file
     * @param  string  $directory  Contoh: 'products', 'ads/images'
     * @param  int  $quality  Kualitas WebP (1-100), default 82
     * @param  int|null  $maxWidth  Opsional: resize proporsional jika lebar melebihi nilai ini
     * @param  string  $disk  Default: 'public'
     * @return string  Path file tersimpan (contoh: 'products/20261217-uuid.webp')
     */
    public static function storeAsWebp(
        UploadedFile $file,
        string $directory = 'uploads',
        int $quality = 82,
        ?int $maxWidth = 1600,
        string $disk = 'public'
    ): string {
        $manager = new ImageManager(new Driver());

        $image = $manager->read($file->getRealPath());

        // Cegah upscaling; hanya kecilkan jika lebar melebihi $maxWidth
        if ($maxWidth !== null && $image->width() > $maxWidth) {
            $image->scaleDown(width: $maxWidth);
        }

        // Encode ke format WebP
        $encoded = $image->toWebp(quality: $quality);

        $cleanDir = trim($directory, '/');
        $filename = now()->format('YmdHis') . '-' . Str::uuid() . '.webp';
        $fullPath = "{$cleanDir}/{$filename}";

        Storage::disk($disk)->put($fullPath, (string) $encoded);

        return $fullPath;
    }

    /**
     * Menghapus file gambar lama dari storage jika ada.
     */
    public static function delete(?string $path, string $disk = 'public'): void
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
