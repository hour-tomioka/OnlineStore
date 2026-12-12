<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

/**
 * Laravel finds this policy automatically for App\Models\Order.
 */
class OrderPolicy
{
    /**
     * A customer may only open their own orders; an admin may open any order.
     */
    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $order->user_id === $user->id;
    }
}
