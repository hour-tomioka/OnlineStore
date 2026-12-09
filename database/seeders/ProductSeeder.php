<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * The 8 shop products, grouped by category slug (see CategorySeeder).
     * Slugs are generated from the product names.
     *
     * @var array<string, list<array{name: string, price: string, stock: int, description: string}>>
     */
    private const array PRODUCTS = [
        'phone-cases' => [
            ['name' => 'Clear Magnetic Phone Case', 'price' => '14.90', 'stock' => 24, 'description' => 'A slim, crystal-clear case with built-in magnets for snap-on chargers and mounts.'],
            ['name' => 'Leather Wallet Case', 'price' => '19.50', 'stock' => 6, 'description' => 'A soft leather flip case with slots for your cards and cash.'],
        ],
        'chargers-cables' => [
            ['name' => '65W USB-C GaN Charger', 'price' => '29.00', 'stock' => 40, 'description' => 'A compact GaN wall charger that powers phones, tablets and laptops at up to 65W.'],
            ['name' => 'Braided USB-C Cable, 2 m', 'price' => '8.90', 'stock' => 120, 'description' => 'A durable nylon-braided USB-C cable, long enough to reach from the wall to your bed.'],
        ],
        'audio' => [
            ['name' => 'Wireless Earbuds Pro', 'price' => '59.00', 'stock' => 0, 'description' => 'True wireless earbuds with active noise cancelling and a pocket charging case.'],
            ['name' => 'Over-ear Bluetooth Headphones', 'price' => '79.00', 'stock' => 12, 'description' => 'Comfortable over-ear headphones with rich sound and all-day battery life.'],
        ],
        'power-banks' => [
            ['name' => 'Power Bank 10,000 mAh', 'price' => '24.90', 'stock' => 3, 'description' => 'A pocket-sized power bank that recharges most phones about twice.'],
            ['name' => 'Power Bank 20,000 mAh, 22.5W', 'price' => '34.90', 'stock' => 18, 'description' => 'A high-capacity power bank with 22.5W fast charging for two devices at once.'],
        ],
    ];

    public function run(): void
    {
        foreach (self::PRODUCTS as $categorySlug => $products) {
            $category = Category::where('slug', $categorySlug)->firstOrFail();

            foreach ($products as $product) {
                Product::updateOrCreate(
                    ['slug' => Str::slug($product['name'])],
                    [...$product, 'category_id' => $category->id],
                );
            }
        }
    }
}
