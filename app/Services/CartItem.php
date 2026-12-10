<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;

/**
 * One line of the cart: a product (fresh from the database), how many
 * the customer wants, and the price for that line.
 */
final readonly class CartItem
{
    public function __construct(
        public Product $product,
        public int $quantity,
    ) {}

    public function unitPrice(): float
    {
        return (float) $this->product->price;
    }

    public function lineTotal(): float
    {
        return round($this->unitPrice() * $this->quantity, 2);
    }

    public function formattedLineTotal(): string
    {
        return '$'.number_format($this->lineTotal(), 2);
    }
}
