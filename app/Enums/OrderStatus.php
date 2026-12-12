<?php

declare(strict_types=1);

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Shipped = 'shipped';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pending',
            self::Paid => 'Paid',
            self::Shipped => 'Shipped',
            self::Cancelled => 'Cancelled',
        };
    }

    /**
     * What the status means for the customer (shown on the Help page).
     */
    public function description(): string
    {
        return match ($this) {
            self::Pending => 'We received your order and are preparing it.',
            self::Paid => 'Your payment is confirmed.',
            self::Shipped => 'Your order is on its way.',
            self::Cancelled => 'The order was cancelled and nothing will be sent.',
        };
    }

    /**
     * Bootstrap badge colour for this status.
     */
    public function color(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Paid => 'info',
            self::Shipped => 'success',
            self::Cancelled => 'secondary',
        };
    }
}
