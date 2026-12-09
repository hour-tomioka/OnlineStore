<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ProductService
{
    public function __construct(
        private readonly SlugGenerator $slugs,
        private readonly ImageUploadService $images,
    ) {}

    /**
     * @param  array{category_id: int|string, name: string, description?: ?string, price: int|float|string, stock: int|string}  $data
     * @param  array<int, UploadedFile>  $files
     */
    public function create(array $data, array $files = []): Product
    {
        return DB::transaction(function () use ($data, $files): Product {
            $product = Product::create([
                ...$data,
                'slug' => $this->slugs->unique(Product::class, $data['name']),
            ]);

            $this->images->storeForProduct($product, $files);

            return $product;
        });
    }

    /**
     * @param  array{category_id: int|string, name: string, description?: ?string, price: int|float|string, stock: int|string}  $data
     * @param  array<int, UploadedFile>  $files
     */
    public function update(Product $product, array $data, array $files = []): Product
    {
        return DB::transaction(function () use ($product, $data, $files): Product {
            $product->fill($data);

            if ($product->isDirty('name')) {
                $product->slug = $this->slugs->unique(Product::class, $product->name, $product->id);
            }

            $product->save();

            $this->images->storeForProduct($product, $files);

            return $product;
        });
    }

    /**
     * A product that appears in an order is kept, so order history stays complete.
     */
    public function canDelete(Product $product): bool
    {
        return ! $product->orderItems()->exists();
    }

    /**
     * Delete the product (its image rows go with it through the database
     * cascade), then remove the image files from disk.
     */
    public function delete(Product $product): void
    {
        $paths = $product->images()->pluck('path')->all();

        $product->delete();

        $this->images->deleteFiles($paths);
    }
}
