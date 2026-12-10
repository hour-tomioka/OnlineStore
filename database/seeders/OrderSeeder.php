<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * About 25 demo orders spread over the last 30 days, so the dashboard charts
 * have something to show. Product stock is NOT changed: these are only examples.
 */
class OrderSeeder extends Seeder
{
    public const int ORDER_COUNT = 25;

    public function run(): void
    {
        $customers = User::where('role', UserRole::Customer->value)->get();
        $products = Product::all();

        if ($customers->isEmpty() || $products->isEmpty()) {
            return; // needs the demo users and ProductSeeder first
        }

        // Mostly paid/shipped, some pending, a few cancelled
        $statuses = [
            ...array_fill(0, 8, OrderStatus::Paid),
            ...array_fill(0, 8, OrderStatus::Shipped),
            ...array_fill(0, 5, OrderStatus::Pending),
            ...array_fill(0, 4, OrderStatus::Cancelled),
        ];

        for ($i = 0; $i < self::ORDER_COUNT; $i++) {
            $placedAt = now()->subDays(fake()->numberBetween(0, 29))->setTime(fake()->numberBetween(8, 21), fake()->numberBetween(0, 59));

            // 1–3 different real products, at their real price
            $lines = $products->random(fake()->numberBetween(1, min(3, $products->count())))
                ->map(fn (Product $product): array => [
                    'product_id' => $product->id,
                    'quantity' => fake()->numberBetween(1, 3),
                    'unit_price' => $product->price,
                ]);

            $subtotal = round($lines->sum(fn (array $line): float => $line['quantity'] * (float) $line['unit_price']), 2);

            $order = Order::factory()
                ->for($customers->random())
                ->status($statuses[$i % count($statuses)])
                ->create([
                    'subtotal' => $subtotal,
                    'discount' => 0,
                    'total' => $subtotal,
                    'created_at' => $placedAt,
                    'updated_at' => $placedAt,
                ]);

            $order->items()->createMany($lines->all());
        }
    }
}
