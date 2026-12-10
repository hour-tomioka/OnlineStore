<?php

declare(strict_types=1);

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->travelTo(now()->setDate(2026, 12, 10)->setTime(15, 0)); // fixed "today" for the labels
    $this->admin = User::factory()->admin()->create();
});

/**
 * An order with one line, placed $daysAgo days ago.
 */
function orderFor(Product $product, int $quantity, int $daysAgo, OrderStatus $status = OrderStatus::Paid): Order
{
    $total = $quantity * (float) $product->price;

    $order = Order::factory()->status($status)->create([
        'subtotal' => $total,
        'total' => $total,
        'created_at' => now()->subDays($daysAgo),
    ]);

    OrderItem::factory()->for($order)->for($product)->create([
        'quantity' => $quantity,
        'unit_price' => $product->price,
    ]);

    return $order;
}

test('the sales report returns 30 days of data', function () {
    $this->actingAs($this->admin)
        ->getJson(route('admin.reports.sales'))
        ->assertOk()
        ->assertJsonStructure(['labels', 'revenue', 'orders', 'top_products'])
        ->assertJsonCount(30, 'labels')
        ->assertJsonCount(30, 'revenue')
        ->assertJsonCount(30, 'orders')
        ->assertJsonPath('labels.0', 'Nov 11')
        ->assertJsonPath('labels.29', 'Dec 10');
});

test('revenue counts orders per day, leaves empty days at 0 and skips cancelled orders', function () {
    $charger = Product::factory()->create(['price' => '28.90']);

    orderFor($charger, 2, daysAgo: 0);                               // $57.80 today
    orderFor($charger, 5, daysAgo: 0, status: OrderStatus::Cancelled); // ignored
    orderFor($charger, 1, daysAgo: 30);                              // too old: before Nov 11

    $response = $this->actingAs($this->admin)->getJson(route('admin.reports.sales'))->assertOk();

    expect($response->json('revenue.29'))->toEqual(57.8)
        ->and($response->json('orders.29'))->toBe(1)
        ->and($response->json('revenue.28'))->toEqual(0)   // yesterday: no orders
        ->and($response->json('orders.28'))->toBe(0)
        ->and(array_sum($response->json('revenue')))->toEqual(57.8);
});

test('top products are sorted by units sold and cancelled orders do not count', function () {
    $cable = Product::factory()->create(['name' => 'Braided USB-C Cable']);
    $charger = Product::factory()->create(['name' => '65W GaN Charger']);
    $case = Product::factory()->create(['name' => 'Clear Phone Case']);

    orderFor($cable, 2, daysAgo: 1);
    orderFor($charger, 3, daysAgo: 2);
    orderFor($charger, 4, daysAgo: 5);
    orderFor($case, 1, daysAgo: 3);
    orderFor($case, 9, daysAgo: 3, status: OrderStatus::Cancelled);

    $this->actingAs($this->admin)
        ->getJson(route('admin.reports.sales'))
        ->assertOk()
        ->assertExactJsonStructure([
            'labels', 'revenue', 'orders',
            'top_products' => ['*' => ['name', 'units']],
        ])
        ->assertJsonPath('top_products', [
            ['name' => '65W GaN Charger', 'units' => 7],
            ['name' => 'Braided USB-C Cable', 'units' => 2],
            ['name' => 'Clear Phone Case', 'units' => 1],
        ]);
});

test('only admins can see the sales report', function () {
    $this->get(route('admin.reports.sales'))->assertRedirect(route('login'));

    $this->actingAs(User::factory()->create())
        ->getJson(route('admin.reports.sales'))
        ->assertForbidden();
});

test('the dashboard loads the chart script and the report URL', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('data-url="'.route('admin.reports.sales').'"', false)
        ->assertSee('admin-dashboard', false);
});
