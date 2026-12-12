<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Models\Product;
use RuntimeException;

/**
 * Thrown by CheckoutService when the cart asks for more than is in stock.
 * Throwing inside DB::transaction() rolls the whole order back.
 */
class InsufficientStockException extends RuntimeException
{
    public static function for(Product $product): self
    {
        return new self("Sorry, only {$product->stock} left of {$product->name}.");
    }

    /**
     * The product was deleted from the shop after it was put in the cart.
     */
    public static function productRemoved(): self
    {
        return new self('Sorry, a product in your cart is no longer available.');
    }
}
