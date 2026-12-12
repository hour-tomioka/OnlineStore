<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Admin changes to an order's status.
 */
class OrderService
{
    /**
     * Cancelling puts the stock back. The order row is locked and re-read inside the
     * transaction, so even two admins clicking "Cancel" at once restore the stock only once.
     * A cancelled order is final: reopening it would sell stock that was already given back.
     *
     * @throws ValidationException when the order is already cancelled
     */
    public function changeStatus(Order $order, OrderStatus $newStatus): Order
    {
        return DB::transaction(function () use ($order, $newStatus): Order {
            $order = Order::query()->lockForUpdate()->findOrFail($order->id);

            if ($order->status === $newStatus) {
                return $order;
            }

            if ($order->status === OrderStatus::Cancelled) {
                throw ValidationException::withMessages([
                    'status' => 'This order is cancelled and its stock was returned, so it can\'t be changed any more.',
                ]);
            }

            if ($newStatus === OrderStatus::Cancelled) {
                foreach ($order->items()->with('product')->get() as $item) {
                    $item->product->increment('stock', $item->quantity);
                }
            }

            $order->status = $newStatus;
            $order->save();

            return $order;
        });
    }
}
