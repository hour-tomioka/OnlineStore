<?php

declare(strict_types=1);

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Database\QueryException;

test('an order links its products through order_items with quantity and unit price', function () {
    $order = Order::factory()->create();
    $product = Product::factory()->create();

    OrderItem::factory()->for($order)->for($product)->create([
        'quantity' => 2,
        'unit_price' => '19.99',
    ]);

    $linked = $order->products()->first();

    expect($linked->is($product))->toBeTrue()
        ->and($linked->pivot->quantity)->toBe(2)
        ->and((float) $linked->pivot->unit_price)->toBe(19.99)
        ->and($order->items->first()->subtotal())->toBe(39.98);
});

test('a new order starts as pending', function () {
    $order = new Order;

    expect($order->status)->toBe(OrderStatus::Pending);
});

test('a customer cannot set status or owner through mass assignment', function () {
    $order = new Order([
        'status' => 'paid',
        'user_id' => 999,
        'total' => '10.00',
    ]);

    expect($order->status)->toBe(OrderStatus::Pending)
        ->and($order->user_id)->toBeNull();
});

test('deleting a category deletes its products and their images', function () {
    $category = Category::factory()->create();
    $product = Product::factory()->for($category)->create();
    ProductImage::factory()->for($product)->primary()->create();

    $category->delete();

    expect(Product::count())->toBe(0)
        ->and(ProductImage::count())->toBe(0);
});

test('deleting an order deletes its items', function () {
    $item = OrderItem::factory()->create();

    $item->order->delete();

    expect(OrderItem::count())->toBe(0);
});

test('a product that has been ordered cannot be deleted', function () {
    $item = OrderItem::factory()->create();

    $item->product->delete();
})->throws(QueryException::class);

test('deleting a user keeps their orders for the shop records', function () {
    $order = Order::factory()->create();

    $order->user->delete();

    expect($order->fresh())->not->toBeNull()
        ->and($order->fresh()->user_id)->toBeNull();
});

test('user orders and product primary image relationships', function () {
    $user = User::factory()->create();
    Order::factory(2)->for($user)->create();

    $product = Product::factory()->create();
    ProductImage::factory()->for($product)->create();
    $primary = ProductImage::factory()->for($product)->primary()->create();

    expect($user->orders)->toHaveCount(2)
        ->and($product->images)->toHaveCount(2)
        ->and($product->primaryImage->is($primary))->toBeTrue();
});

test('stock helpers drive the stock badges', function (int $stock, bool $inStock, bool $lowStock) {
    $product = Product::factory()->make(['stock' => $stock]);

    expect($product->isInStock())->toBe($inStock)
        ->and($product->isLowStock())->toBe($lowStock);
})->with([
    'out of stock' => [0, false, false],
    'one left' => [1, true, true],
    'exactly the threshold' => [5, true, true],
    'just above the threshold' => [6, true, false],
]);

test('the seeders create the 4 categories and 8 products', function () {
    $this->seed([CategorySeeder::class, ProductSeeder::class]);

    expect(Category::pluck('name')->all())->toBe(CategorySeeder::NAMES)
        ->and(Product::count())->toBe(8);

    Category::all()->each(fn (Category $category) => expect($category->products)->toHaveCount(2));
});
