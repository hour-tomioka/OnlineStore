<?php

declare(strict_types=1);

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->customer = User::factory()->create();
});

test('guests are sent to login from my orders', function () {
    $this->get(route('orders.index'))->assertRedirect(route('login'));
});

test('my orders lists only my own orders with their status', function () {
    $mine = Order::factory()->for($this->customer)->status(OrderStatus::Shipped)->create(['total' => '42.50']);
    $someoneElses = Order::factory()->create(['total' => '99.99']);

    $this->actingAs($this->customer)
        ->get(route('orders.index'))
        ->assertOk()
        ->assertSee($mine->number())
        ->assertSee('$42.50')
        ->assertSee('Shipped')
        ->assertDontSee($someoneElses->number())
        ->assertDontSee('$99.99');
});

test('my orders shows 10 per page, newest first', function () {
    Order::factory()->for($this->customer)->count(11)
        ->sequence(fn ($sequence) => ['created_at' => now()->subDays($sequence->index)])
        ->create();
    $oldest = Order::query()->oldest()->first();

    $this->actingAs($this->customer)->get(route('orders.index'))
        ->assertDontSee($oldest->number());

    $this->actingAs($this->customer)->get(route('orders.index', ['page' => 2]))
        ->assertSee($oldest->number());
});

test('an order page shows the items, prices, discount, total and shipping', function () {
    $order = Order::factory()->for($this->customer)->create([
        'subtotal' => '66.70',
        'discount' => '6.67',
        'total' => '60.03',
        'shipping_address' => 'No. 12, Street 271, Phnom Penh',
    ]);
    $product = Product::factory()->create(['name' => '65W USB-C GaN Charger', 'price' => '35.00']);
    OrderItem::factory()->for($order)->for($product)->create(['quantity' => 2, 'unit_price' => '28.90']);

    $this->actingAs($this->customer)
        ->get(route('orders.show', $order))
        ->assertOk()
        ->assertSeeInOrder(['65W USB-C GaN Charger', '$28.90', '× 2', '$57.80'])
        ->assertSeeInOrder(['$66.70', '−$6.67', '$60.03'])
        ->assertSee('No. 12, Street 271, Phnom Penh')
        ->assertDontSee('$35.00'); // the price paid, not today's price
});

test('opening another customer\'s order is forbidden', function () {
    $someoneElses = Order::factory()->create();

    $this->actingAs($this->customer)
        ->get(route('orders.show', $someoneElses))
        ->assertForbidden();
});

test('only the owner or an admin may view an order', function (Closure $makeUser, bool $allowed) {
    $order = Order::factory()->for($this->customer)->create();

    expect($makeUser()->can('view', $order))->toBe($allowed);
})->with([
    'owner' => [fn () => test()->customer, true],
    'admin' => [fn () => User::factory()->admin()->create(), true],
    'another customer' => [fn () => User::factory()->create(), false],
]);

test('my account shows my 3 latest orders', function () {
    $orders = Order::factory()->for($this->customer)->count(4)
        ->sequence(fn ($sequence) => ['created_at' => now()->subDays($sequence->index)])
        ->create();

    $this->actingAs($this->customer)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeInOrder([$orders[0]->number(), $orders[1]->number(), $orders[2]->number()])
        ->assertDontSee($orders[3]->number());
});
