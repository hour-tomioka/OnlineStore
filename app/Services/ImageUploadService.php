<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUploadService
{
    public const string DISK = 'public';

    public const string DIRECTORY = 'products';

    /**
     * Save uploaded files to storage/app/public/products with random names
     * and create a ProductImage row for each. If the product has no primary
     * image yet, the first uploaded file becomes the primary one.
     *
     * @param  array<int, UploadedFile>  $files
     */
    public function storeForProduct(Product $product, array $files): void
    {
        $needsPrimary = ! $product->images()->where('is_primary', true)->exists();

        foreach ($files as $file) {
            $product->images()->create([
                'path' => $file->store(self::DIRECTORY, self::DISK),
                'is_primary' => $needsPrimary,
            ]);

            $needsPrimary = false;
        }
    }

    /**
     * Delete one image row and its file. If it was the primary image,
     * the next remaining image is promoted so the product keeps a thumbnail.
     */
    public function delete(ProductImage $image): void
    {
        $product = $image->product;
        $wasPrimary = $image->is_primary;

        $image->delete();
        Storage::disk(self::DISK)->delete($image->path);

        if ($wasPrimary) {
            $product->images()->oldest('id')->first()?->update(['is_primary' => true]);
        }
    }

    /**
     * Delete the files of the given paths from disk (the rows are removed
     * by the database cascade when the product is deleted).
     *
     * @param  array<int, string>  $paths
     */
    public function deleteFiles(array $paths): void
    {
        if ($paths !== []) {
            Storage::disk(self::DISK)->delete($paths);
        }
    }
}
