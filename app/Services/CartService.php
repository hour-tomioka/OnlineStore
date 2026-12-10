<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

/**
 * The shopping cart, kept in the session as [product_id => quantity].
 *
 * Prices and stock are NEVER stored in the session: they are always read
 * fresh from the database, so a customer can't change a price and the cart
 * always reflects the current stock.
 */
class CartService
{
    public const string SESSION_KEY = 'cart';

    public function __construct(private readonly Session $session) {}

    /**
     * Add some of a product to the cart (on top of what is already there).
     * Returns the new quantity of that product in the cart.
     *
     * @throws ValidationException when the product is out of stock or there isn't enough stock
     */
    public function add(Product $product, int $quantity): int
    {
        $this->ensureInStock($product);

        $inCart = $this->quantityOf($product);
        $newQuantity = $inCart + $quantity;

        if ($newQuantity > $product->stock) {
            $message = "Only {$product->stock} left in stock";

            throw ValidationException::withMessages([
                'quantity' => $inCart > 0
                    ? "{$message} (you already have {$inCart} in your cart)."
                    : "{$message}.",
            ]);
        }

        $this->put($product->id, $newQuantity);

        return $newQuantity;
    }

    /**
     * Set the quantity of a product in the cart.
     *
     * @throws ValidationException when the product is out of stock or there isn't enough stock
     */
    public function update(Product $product, int $quantity): void
    {
        $this->ensureInStock($product);

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock} left in stock.",
            ]);
        }

        $this->put($product->id, $quantity);
    }

    public function remove(Product $product): void
    {
        $cart = $this->raw();
        unset($cart[$product->id]);

        $this->session->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        $this->session->forget(self::SESSION_KEY);
    }

    public function quantityOf(Product $product): int
    {
        return $this->raw()[$product->id] ?? 0;
    }

    /**
     * The cart lines with fresh products. This also repairs the cart:
     * products that were deleted are dropped silently, and quantities above
     * the current stock are lowered (with an info message for the customer).
     *
     * @return Collection<int, CartItem>
     */
    public function items(): Collection
    {
        return $this->resolve(repair: true);
    }

    /**
     * Total number of units in the cart (for the navbar badge).
     */
    public function count(): int
    {
        return $this->resolve(repair: false)->sum(fn (CartItem $item): int => $item->quantity);
    }

    public function subtotal(): float
    {
        return round($this->resolve(repair: false)->sum(fn (CartItem $item): float => $item->lineTotal()), 2);
    }

    /**
     * The subtotal as shown to customers, e.g. "$57.80".
     */
    public function formattedSubtotal(): string
    {
        return '$'.number_format($this->subtotal(), 2);
    }

    public function isEmpty(): bool
    {
        return $this->raw() === [];
    }

    /**
     * Load the products in the cart and match them against current stock.
     * With $repair = false nothing is written, so counting the badge on every
     * page never changes the cart behind the customer's back.
     *
     * @return Collection<int, CartItem>
     */
    private function resolve(bool $repair): Collection
    {
        $cart = $this->raw();

        if ($cart === []) {
            return collect();
        }

        $products = Product::query()
            ->with('primaryImage')
            ->whereKey(array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = collect();
        $repaired = [];
        $notices = [];

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if ($product === null) {
                continue; // deleted from the shop: drop it silently
            }

            if (! $product->isInStock()) {
                $notices[] = "{$product->name} is now out of stock and was removed from your cart.";

                continue;
            }

            if ($quantity > $product->stock) {
                $quantity = $product->stock;
                $notices[] = "Only {$product->stock} of {$product->name} left, so we lowered the quantity in your cart.";
            }

            $repaired[$productId] = $quantity;
            $items->push(new CartItem($product, $quantity));
        }

        if ($repair && $repaired !== $cart) {
            $this->session->put(self::SESSION_KEY, $repaired);
        }

        if ($repair && $notices !== []) {
            // now(): show the message on this page, not the next one
            $this->session->now('status', implode(' ', $notices));
        }

        return $items;
    }

    /**
     * @throws ValidationException
     */
    private function ensureInStock(Product $product): void
    {
        if (! $product->isInStock()) {
            throw ValidationException::withMessages([
                'quantity' => "Sorry, {$product->name} is out of stock.",
            ]);
        }
    }

    private function put(int $productId, int $quantity): void
    {
        $cart = $this->raw();
        $cart[$productId] = $quantity;

        $this->session->put(self::SESSION_KEY, $cart);
    }

    /**
     * @return array<int, int>
     */
    private function raw(): array
    {
        /** @var array<int, int> $cart */
        $cart = $this->session->get(self::SESSION_KEY, []);

        return $cart;
    }
}
