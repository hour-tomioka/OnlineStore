<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductImage;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;

class ProductImageController extends Controller
{
    public function destroy(ProductImage $productImage, ImageUploadService $images): RedirectResponse
    {
        $product = $productImage->product;

        $images->delete($productImage);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Image removed.');
    }
}
