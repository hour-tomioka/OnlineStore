<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown by CheckoutService when the applied promo code stopped being valid
 * between the cart page and "Place order" (expired, used up, deleted...).
 * The order is not placed, so the customer is never charged a price they didn't see.
 */
class PromoCodeUnavailableException extends RuntimeException
{
    public static function for(string $code, string $reason): self
    {
        return new self("Promo code {$code} was removed: {$reason} Please check your new total.");
    }
}
