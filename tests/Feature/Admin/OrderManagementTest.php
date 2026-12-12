<?php

declare(strict_types=1);

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

test('customers get 403 on the order admin pages', function () {
    $customer = User::factory()->create();
    $order = Order::factory()->for($customer)->create();

    $this->actingAs($customer)->get(route('admin.orders.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.orders.show', $order))->assertForbidden();
    $this->actingAs($customer)
        ->patch(route('admin.orders.update-status', $order), ['status' => 'shipped'])
        ->assertForbidden();

    expect($order->fresh()->status)->toBe(OrderStatus::Pending);
});

test('the order list can be filtered by status', function () {
    $paid = Order::factory()->status(OrderStatus::Paid)->create();
    $shipped = Order::factory()->status(OrderStatus::Shipped)->create();

    $this->actingAs($this->admin)
        ->get(route('admin.orders.index', ['status' => 'paid']))
        ->assertOk()
        ->assertSee($paid->number())
        ->assertDontSee($shipped->number());
});

test('the order list can be searched by order number or customer', function (Closure $term) {
    $wanted = Order::factory()->for(User::factory()->create(['name' => 'Sok Dara', 'email' => 'dara@example.com']))->create();
    $other = Order::factory()->for(User::factory()->create(['name' => 'Chan Vanna', 'email' => 'vanna@example.com']))->create();

    $this->actingAs($this->admin)
        ->get(route('admin.orders.index', ['search' => $term($wanted)]))
        ->assertOk()
        ->assertSee($wanted->number())
        ->assertDontSee($other->number());
})->with([
    'order number' => [fn (Order $order) => $order->number()],
    'order number without # and zeros' => [fn (Order $order) => (string) $order->id],
    'customer name' => [fn () => 'dara'],
    'customer email' => [fn () => 'dara@example'],
]);

test('the order list shows 15 per page', function () {
    Order::factory()->count(16)
        ->sequence(fn ($sequence) => ['created_at' => now()->subDays($sequence->index)])
        ->create();
    $oldest = Order::query()->oldest()->first();

    $this->actingAs($this->admin)->get(route('admin.orders.index'))->assertDontSee($oldest->number());
    $this->actingAs($this->admin)->get(route('admin.orders.index', ['page' => 2]))->assertSee($oldest->number());
});

test('the admin can open any order', function () {
    $order = Order::factory()->create();
    OrderItem::factory()->for($order)->for(Product::factory()->create(['name' => 'Wireless Earbuds']))->create();

    $this->actingAs($this->admin)
        ->get(route('admin.orders.show', $order))
        ->assertOk()
        ->assertSee($order->number())
        ->assertSee('Wireless Earbuds');
});

test('the admin can change the status', function () {
    $order = Order::factory()->create();

    $this->actingAs($this->admin)
        ->patch(route('admin.orders.update-status', $order), ['status' => 'shipped'])
        ->assertRedirect(route('admin.orders.show', $order))
        ->assertSessionHas('success', "Order {$order->number()} is now Shipped.");

    expect($order->fresh()->status)->toBe(OrderStatus::Shipped);
});

test('an unknown status is rejected', function () {
    $order = Order::factory()->create();

    $this->actingAs($this->admin)
        ->patch(route('admin.orders.update-status', $order), ['status' => 'refunded'])
        ->assertSessionHasErrors(['status' => 'The selected status is invalid.']);

    expect($order->fresh()->status)->toBe(OrderStatus::Pending);
});

test('cancelling returns the stock exactly once', function () {
    $product = Product::factory()->create(['stock' => 3]);
    $order = Order::factory()->status(OrderStatus::Paid)->create();
    OrderItem::factory()->for($order)->for($product)->create(['quantity' => 2]);

    $this->actingAs($this->admin)
        ->patch(route('admin.orders.update-status', $order), ['status' => 'cancelled'])
        ->assertSessionHas('success', "Order {$order->number()} cancelled and its stock returned.");

    expect($product->fresh()->stock)->toBe(5);

    // cancelling again changes nothing
    $this->actingAs($this->admin)->patch(route('admin.orders.update-status', $order), ['status' => 'cancelled']);

    expect($product->fresh()->stock)->toBe(5);
});

test('a cancelled order cannot be reopened', function () {
    $product = Product::factory()->create(['stock' => 3]);
    $order = Order::factory()->status(OrderStatus::Cancelled)->create();
    OrderItem::factory()->for($order)->for($product)->create(['quantity' => 2]);

    $this->actingAs($this->admin)
        ->patch(route('admin.orders.update-status', $order), ['status' => 'paid'])
        ->assertSessionHasErrors(['status' => 'This order is cancelled and its stock was returned, so it can\'t be changed any more.']);

    expect($order->fresh()->status)->toBe(OrderStatus::Cancelled)
        ->and($product->fresh()->stock)->toBe(3);
});

test('the dashboard shows the order count and revenue without cancelled orders', function () {
    Order::factory()->create(['total' => '100.00']);
    Order::factory()->status(OrderStatus::Shipped)->create(['total' => '50.50']);
    Order::factory()->status(OrderStatus::Cancelled)->create(['total' => '999.00']);

    $this->actingAs($this->admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSeeInOrder([
            '<i class="bi bi-receipt text-primary"></i> Orders', '<p class="stat-value mb-0">3</p>',
            '<i class="bi bi-cash-stack text-success"></i> Revenue', '<p class="stat-value mb-0">$150.50</p>',
        ], false);
});
