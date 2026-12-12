<?php

declare(strict_types=1);

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;

/**
 * Record that $units of $product were sold in one order with the given status.
 */
function sell(Product $product, int $units, OrderStatus $status = OrderStatus::Paid): void
{
    OrderItem::factory()
        ->for(Order::factory()->status($status))
        ->for($product)
        ->create(['quantity' => $units]);
}

test('the shop home carousel shows the best sellers, most units first', function () {
    $earbuds = Product::factory()->create(['name' => 'Wireless Earbuds Pro']);
    $charger = Product::factory()->create(['name' => '65W USB-C GaN Charger']);
    sell($earbuds, 2);
    sell($charger, 3);
    sell($charger, 1, OrderStatus::Shipped);
    Product::factory()->create(['name' => 'Never Sold Cable']);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('id="best-sellers"', false)
        ->assertSeeInOrder(['#1 best seller', '65W USB-C GaN Charger', '#2 best seller', 'Wireless Earbuds Pro'])
        ->assertDontSee('#3 best seller');
});

test('cancelled orders do not count towards best sellers', function () {
    $case = Product::factory()->create(['name' => 'Clear Magnetic Phone Case']);
    $bank = Product::factory()->create(['name' => 'Power Bank 10,000 mAh']);
    sell($case, 10, OrderStatus::Cancelled);
    sell($case, 1);
    sell($bank, 2);

    $this->get(route('home'))
        ->assertSeeInOrder(['#1 best seller', 'Power Bank 10,000 mAh', '#2 best seller', 'Clear Magnetic Phone Case']);
});

test('sold out products are left out of the carousel', function () {
    sell(Product::factory()->outOfStock()->create(['name' => 'Sold Out Earbuds']), 5);
    sell(Product::factory()->create(['name' => 'Braided USB-C Cable']), 1);

    $this->get(route('home'))
        ->assertSeeInOrder(['#1 best seller', 'Braided USB-C Cable'])
        ->assertDontSee('#2 best seller');
});

test('the carousel shows at most 5 products', function () {
    Product::factory()->count(6)->create()->each(fn (Product $product) => sell($product, 1));

    $this->get(route('home'))
        ->assertSee('#5 best seller')
        ->assertDontSee('#6 best seller');
});

test('without any sales the plain banner is shown', function () {
    Product::factory()->create();

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('id="best-sellers"', false)
        ->assertSee("Tech accessories you'll actually use", false);
});

test('search, category and later pages show the banner instead of the carousel', function (array $query) {
    $product = Product::factory()->create(['name' => 'Wireless Earbuds Pro']);
    Product::factory()->count(12)->create();
    sell($product, 1);

    $this->get(route('home', $query))
        ->assertOk()
        ->assertDontSee('id="best-sellers"', false);
})->with([
    'search' => [['q' => 'earbuds']],
    'category' => [['category' => 'audio']],
    'page 2' => [['page' => 2]],
]);

test('the search bar is at the top of every shop page', function () {
    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSeeInOrder(['<header class="shop-topbar">', 'name="q"', '</header>'], false);
});
