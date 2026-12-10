<?php

declare(strict_types=1);

use App\Models\Product;
use App\Models\PromoCode;
use App\Services\CartService;

beforeEach(function () {
    // 2 × $28.90 = $57.80 in the cart
    $this->product = Product::factory()->create([
        'name' => '65W USB-C GaN Charger',
        'price' => '28.90',
        'stock' => 10,
    ]);

    $this->post(route('cart.add'), ['product_id' => $this->product->id, 'quantity' => 2]);
});

test('discounts are calculated correctly', function (PromoCode $promoCode, float $subtotal, float $expected) {
    expect($promoCode->discountFor($subtotal))->toBe($expected);
})->with([
    '10% of $57.80' => fn () => [PromoCode::factory()->percent(10)->make(), 57.80, 5.78],
    '15% rounds to cents' => fn () => [PromoCode::factory()->percent(15)->make(), 33.33, 5.0],
    '$5 off' => fn () => [PromoCode::factory()->fixed(5)->make(), 57.80, 5.0],
    '$50 off a $20 cart is capped at $20' => fn () => [PromoCode::factory()->fixed(50)->make(), 20.0, 20.0],
]);

test('a customer can apply a code and the cart shows the discount and total', function () {
    PromoCode::factory()->percent(10)->create(['code' => 'SAVE10']);

    $this->post(route('cart.promo.apply'), ['code' => 'save10'])
        ->assertRedirect(route('cart.index'))
        ->assertSessionHasNoErrors()
        ->assertSessionHas(CartService::PROMO_SESSION_KEY, 'SAVE10');

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSeeInOrder(['$57.80', 'SAVE10 (−10%)', '−$5.78', 'Total', '$52.02']);
});

test('an unusable code is rejected with the right message', function (Closure $makeCode, string $typed, string $message) {
    $makeCode();

    $this->from(route('cart.index'))
        ->post(route('cart.promo.apply'), ['code' => $typed])
        ->assertRedirect(route('cart.index'))
        ->assertSessionHasErrors(['code' => $message])
        ->assertSessionMissing(CartService::PROMO_SESSION_KEY);
})->with([
    'unknown' => [fn () => null, 'NOPE', 'Code not found.'],
    'expired' => [fn () => PromoCode::factory()->expired()->create(['code' => 'OLDCODE']), 'OLDCODE', 'This code has expired.'],
    'inactive' => [fn () => PromoCode::factory()->inactive()->create(['code' => 'PAUSED']), 'PAUSED', 'This code is no longer active.'],
    'at max uses' => [fn () => PromoCode::factory()->usedUp(3)->create(['code' => 'ONCE']), 'ONCE', 'This code has reached its usage limit.'],
    'below minimum' => [fn () => PromoCode::factory()->fixed(5)->create(['code' => 'BIG', 'min_subtotal' => 100]), 'BIG', 'Minimum order is $100.00.'],
]);

test('a code is dropped with a message when the cart falls below its minimum', function () {
    PromoCode::factory()->fixed(5)->create(['code' => 'WELCOME5', 'min_subtotal' => 30]);
    $this->post(route('cart.promo.apply'), ['code' => 'WELCOME5'])->assertSessionHasNoErrors();

    $this->patch(route('cart.update', $this->product), ['quantity' => 1]); // $28.90 < $30

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee('Promo code WELCOME5 was removed: Minimum order is $30.00.')
        ->assertDontSee('−$5.00');

    expect(session(CartService::PROMO_SESSION_KEY))->toBeNull();
});

test('a customer can remove an applied code', function () {
    PromoCode::factory()->percent(10)->create(['code' => 'SAVE10']);
    $this->post(route('cart.promo.apply'), ['code' => 'SAVE10']);

    $this->delete(route('cart.promo.remove'))
        ->assertRedirect(route('cart.index'))
        ->assertSessionMissing(CartService::PROMO_SESSION_KEY);
});
