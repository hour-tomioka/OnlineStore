<?php

declare(strict_types=1);

use App\Models\Product;
use App\Services\CartService;

beforeEach(function () {
    $this->product = Product::factory()->create([
        'name' => '65W USB-C GaN Charger',
        'price' => '28.90',
        'stock' => 5,
    ]);
});

test('an AJAX add returns JSON with the message, count and subtotal', function () {
    $this->postJson(route('cart.add'), ['product_id' => $this->product->id, 'quantity' => 2])
        ->assertOk()
        ->assertExactJson([
            'message' => 'Added 2 × 65W USB-C GaN Charger to your cart.',
            'count' => 2,
            'subtotal' => '$57.80',
        ]);
});

test('the count in the JSON matches the cart after two adds', function () {
    $this->postJson(route('cart.add'), ['product_id' => $this->product->id, 'quantity' => 1]);

    $response = $this->postJson(route('cart.add'), ['product_id' => $this->product->id, 'quantity' => 2])
        ->assertOk();

    expect($response->json('count'))
        ->toBe(3)
        ->toBe(app(CartService::class)->count());
});

test('adding more than the stock returns a 422 JSON error for quantity', function () {
    $this->postJson(route('cart.add'), ['product_id' => $this->product->id, 'quantity' => 6])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['quantity' => 'Only 5 left in stock.']);

    expect(app(CartService::class)->count())->toBe(0);
});

test('adding an out of stock product returns a 422 JSON error', function () {
    $soldOut = Product::factory()->create(['name' => 'Mechanical Keyboard', 'stock' => 0]);

    $this->postJson(route('cart.add'), ['product_id' => $soldOut->id, 'quantity' => 1])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Sorry, Mechanical Keyboard is out of stock.')
        ->assertJsonValidationErrors('quantity');
});

test('without the JSON header the add still redirects back (no-JavaScript fallback)', function () {
    $this->from(route('home'))
        ->post(route('cart.add'), ['product_id' => $this->product->id, 'quantity' => 1])
        ->assertRedirect(route('home'))
        ->assertSessionHas('success', 'Added 1 × 65W USB-C GaN Charger to your cart.');
});

test('product cards and the product page mark their forms for AJAX', function () {
    $this->get(route('home'))->assertOk()->assertSee('data-ajax-cart', false);

    $this->get(route('products.show', $this->product))->assertOk()->assertSee('data-ajax-cart', false);
});
