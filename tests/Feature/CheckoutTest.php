<?php

declare(strict_types=1);

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use App\Services\CartService;

beforeEach(function () {
    $this->customer = User::factory()->create(['name' => 'Sok Dara']);
    $this->charger = Product::factory()->create(['name' => '65W USB-C GaN Charger', 'price' => '28.90', 'stock' => 10]);
    $this->cable = Product::factory()->create(['name' => 'Braided USB-C Cable', 'price' => '8.90', 'stock' => 5]);
});

/**
 * @return array<string, string>
 */
function shippingDetails(array $overrides = []): array
{
    return [
        'shipping_name' => 'Sok Dara',
        'shipping_phone' => '+855 12 345 678',
        'shipping_address' => 'No. 12, Street 271, Phnom Penh',
        ...$overrides,
    ];
}

/**
 * Put 2 chargers + 1 cable in the session cart: 2 × $28.90 + $8.90 = $66.70.
 */
function fillCart(): void
{
    test()->post(route('cart.add'), ['product_id' => test()->charger->id, 'quantity' => 2]);
    test()->post(route('cart.add'), ['product_id' => test()->cable->id, 'quantity' => 1]);
}

test('a guest is sent to login from checkout and comes back with the cart intact', function () {
    fillCart();

    $this->get(route('checkout.create'))->assertRedirect(route('login'));

    $this->post(route('login'), ['email' => $this->customer->email, 'password' => 'password'])
        ->assertRedirect(route('checkout.create'));

    $this->get(route('checkout.create'))
        ->assertOk()
        ->assertSee('value="Sok Dara"', false) // name prefilled
        ->assertSeeInOrder(['65W USB-C GaN Charger', 'Braided USB-C Cable', 'Total', '$66.70']);
});

test('placing an order saves the order and items, decrements stock and clears the cart', function () {
    $this->actingAs($this->customer);
    fillCart();

    $response = $this->post(route('checkout.store'), shippingDetails());

    $order = Order::sole();
    $response->assertRedirect(route('orders.show', $order))
        ->assertSessionHas('success', "Thank you! Your order {$order->number()} has been placed.");

    expect($order)
        ->user_id->toBe($this->customer->id)
        ->status->toBe(OrderStatus::Pending)
        ->subtotal->toBe('66.70')
        ->discount->toBe('0.00')
        ->total->toBe('66.70')
        ->shipping_phone->toBe('+855 12 345 678');

    expect($order->items()->orderBy('product_id')->get(['product_id', 'quantity', 'unit_price'])->toArray())->toBe([
        ['product_id' => $this->charger->id, 'quantity' => 2, 'unit_price' => '28.90'],
        ['product_id' => $this->cable->id, 'quantity' => 1, 'unit_price' => '8.90'],
    ]);

    expect($this->charger->fresh()->stock)->toBe(8)
        ->and($this->cable->fresh()->stock)->toBe(4)
        ->and(session(CartService::SESSION_KEY))->toBeNull();
});

test('the total, status and owner are decided by the server, not the form', function () {
    $otherUser = User::factory()->create();
    $this->actingAs($this->customer);
    fillCart();

    $this->post(route('checkout.store'), shippingDetails([
        'total' => '0.01',
        'subtotal' => '0.01',
        'discount' => '66.69',
        'status' => 'paid',
        'user_id' => $otherUser->id,
    ]));

    expect(Order::sole())
        ->total->toBe('66.70')
        ->discount->toBe('0.00')
        ->status->toBe(OrderStatus::Pending)
        ->user_id->toBe($this->customer->id);
});

test('the promo discount is saved on the order and the code use is counted', function () {
    $promoCode = PromoCode::factory()->percent(10)->create(['code' => 'SAVE10']);
    $this->actingAs($this->customer);
    fillCart();
    $this->post(route('cart.promo.apply'), ['code' => 'SAVE10'])->assertSessionHasNoErrors();

    $this->post(route('checkout.store'), shippingDetails())->assertSessionHasNoErrors();

    expect(Order::sole())
        ->subtotal->toBe('66.70')
        ->discount->toBe('6.67')
        ->total->toBe('60.03')
        ->promo_code_id->toBe($promoCode->id)
        ->and($promoCode->fresh()->used_count)->toBe(1)
        ->and(session(CartService::PROMO_SESSION_KEY))->toBeNull();
});

test('a code that ran out after it was applied stops the order and is removed', function () {
    $promoCode = PromoCode::factory()->percent(10)->create(['code' => 'ONCE', 'max_uses' => 1]);
    $this->actingAs($this->customer);
    fillCart();
    $this->post(route('cart.promo.apply'), ['code' => 'ONCE'])->assertSessionHasNoErrors();

    $promoCode->forceFill(['used_count' => 1])->save(); // someone else used the last one

    $this->post(route('checkout.store'), shippingDetails())
        ->assertRedirect(route('checkout.create'))
        ->assertSessionHas('error', 'Promo code ONCE was removed: This code has reached its usage limit. Please check your new total.');

    expect(Order::count())->toBe(0)
        ->and($this->charger->fresh()->stock)->toBe(10)
        ->and(session(CartService::PROMO_SESSION_KEY))->toBeNull()
        ->and(session(CartService::SESSION_KEY))->not->toBeNull();
});

test('overselling is refused: no order is saved and no stock changes', function () {
    $this->actingAs($this->customer);
    fillCart();
    $this->cable->update(['stock' => 0]); // another customer bought the last cable

    $this->post(route('checkout.store'), shippingDetails())
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error', 'Sorry, only 0 left of Braided USB-C Cable.');

    expect(Order::count())->toBe(0)
        ->and($this->charger->fresh()->stock)->toBe(10)
        ->and($this->cable->fresh()->stock)->toBe(0)
        ->and(session(CartService::SESSION_KEY))->toBe([$this->charger->id => 2, $this->cable->id => 1]);
});

test('an empty cart cannot check out', function () {
    $this->actingAs($this->customer);

    $this->get(route('checkout.create'))
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error', 'Your cart is empty. Add something before checking out.');

    $this->post(route('checkout.store'), shippingDetails())
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('error');

    expect(Order::count())->toBe(0);
});

test('shipping details are required', function () {
    $this->actingAs($this->customer);
    fillCart();

    $this->from(route('checkout.create'))
        ->post(route('checkout.store'), [])
        ->assertRedirect(route('checkout.create'))
        ->assertSessionHasErrors([
            'shipping_name' => 'The name field is required.',
            'shipping_phone' => 'The phone number field is required.',
            'shipping_address' => 'The address field is required.',
        ]);

    expect(Order::count())->toBe(0);
});

test('a phone number with letters is rejected', function () {
    $this->actingAs($this->customer);
    fillCart();

    $this->post(route('checkout.store'), shippingDetails(['shipping_phone' => 'call me maybe']))
        ->assertSessionHasErrors(['shipping_phone' => 'Please enter a valid phone number (digits, spaces, +, - and brackets).']);

    expect(Order::count())->toBe(0);
});
