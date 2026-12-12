<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\InsufficientStockException;
use App\Exceptions\PromoCodeUnavailableException;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Turns the session cart into an order.
 *
 * Everything happens inside ONE database transaction, and the product rows
 * (and the promo code row) are locked with lockForUpdate(). Two customers
 * buying the last item at the same moment are handled one after the other:
 * the second one sees the new stock and gets an InsufficientStockException.
 * Any exception rolls everything back, so there is never half an order.
 */
class CheckoutService
{
    public function __construct(private readonly CartService $cart) {}

    /**
     * @param  array{shipping_name: string, shipping_phone: string, shipping_address: string}  $shipping
     *
     * @throws InsufficientStockException when a product doesn't have enough stock (nothing is saved)
     * @throws PromoCodeUnavailableException when the applied code can't be used any more (nothing is saved)
     */
    public function placeOrder(User $user, array $shipping): Order
    {
        $lines = $this->cart->lines();
        $promoCodeText = $this->cart->appliedPromoCode();

        $order = DB::transaction(function () use ($user, $shipping, $lines, $promoCodeText): Order {
            // Lock in id order, so two checkouts always lock rows in the same order (no deadlock)
            $products = Product::query()
                ->whereKey(array_keys($lines))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0.0;

            foreach ($lines as $productId => $quantity) {
                $product = $products->get($productId) ?? throw InsufficientStockException::productRemoved();

                if ($quantity > $product->stock) {
                    throw InsufficientStockException::for($product);
                }

                $subtotal += (float) $product->price * $quantity; // current price from the database
            }

            $subtotal = round($subtotal, 2);
            $promoCode = $promoCodeText === null ? null : $this->lockUsablePromoCode($promoCodeText, $subtotal);
            $discount = $promoCode?->discountFor($subtotal) ?? 0.0;

            $order = new Order([
                ...$shipping,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => round($subtotal - $discount, 2),
            ]);

            // Not fillable on purpose, so they are set explicitly here
            $order->user_id = $user->id;
            $order->status = OrderStatus::Pending;
            $order->promo_code_id = $promoCode?->id;
            $order->save();

            foreach ($lines as $productId => $quantity) {
                $product = $products->get($productId);

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                ]);

                $product->decrement('stock', $quantity);
            }

            $promoCode?->increment('used_count');

            return $order;
        });

        // Only reached when the transaction committed
        $this->cart->clear();

        return $order;
    }

    /**
     * Load and lock the promo code, and check it again: another customer may have
     * used the last allowed use, or it may have expired since it was applied.
     *
     * @throws PromoCodeUnavailableException
     */
    private function lockUsablePromoCode(string $code, float $subtotal): PromoCode
    {
        $promoCode = PromoCode::query()
            ->where('code', PromoCode::normalize($code))
            ->lockForUpdate()
            ->first();

        $reason = $promoCode === null
            ? 'This code no longer exists.'
            : $promoCode->rejectionReasonFor($subtotal);

        if ($reason !== null) {
            throw PromoCodeUnavailableException::for($code, $reason);
        }

        return $promoCode;
    }
}
