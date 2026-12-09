<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Product;

/**
 * Same rules as creating a product, but the image limit counts the
 * images the product already has (4 in total).
 */
class UpdateProductRequest extends StoreProductRequest
{
    protected function maxNewImages(): int
    {
        /** @var Product $product */
        $product = $this->route('product');

        return max(0, self::MAX_IMAGES - $product->images()->count());
    }
}
