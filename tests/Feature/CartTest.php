<?php

declare(strict_types=1);

use App\Models\Product;
use App\Services\CartService;

beforeEach(function () {
    $this->product = Product::factory()->create([
        'name' => 'Braided USB-C Cable',
        'price' => '8.90',
        'stock' => 5,
    ]);
});

test('a guest can add to cart and sees it on the cart page with the correct subtotal', function () {
    $this->from(route('products.show', $this->product))
        ->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 3])
        ->assertRedirect(route('products.show', $this->product))
        ->assertSessionHas('success', 'Added 3 × Braided USB-C Cable to your cart.');

    $this->assertGuest();

    $this->get('/cart')
        ->assertOk()
        ->assertSee('Braided USB-C Cable')
        ->assertSee('$8.90')
        ->assertSee('$26.70')
        ->assertSee('Proceed to checkout');
});

test('the add to cart button on a product card adds one', function () {
    $this->post('/cart/items', ['product_id' => $this->product->id])
        ->assertSessionHasNoErrors();

    expect(session(CartService::SESSION_KEY))->toBe([$this->product->id => 1]);
});

test('adding more than the stock fails with a validation error', function () {
    $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 6])
        ->assertSessionHasErrors(['quantity' => 'Only 5 left in stock.']);

    expect(session(CartService::SESSION_KEY))->toBeNull();
});

test('adding an out of stock product fails', function () {
    $soldOut = Product::factory()->outOfStock()->create();

    $this->post('/cart/items', ['product_id' => $soldOut->id, 'quantity' => 1])
        ->assertSessionHasErrors('quantity');

    expect(session(CartService::SESSION_KEY))->toBeNull();
});

test('a non-existent product_id fails validation', function () {
    $this->post('/cart/items', ['product_id' => 9999, 'quantity' => 1])
        ->assertSessionHasErrors('product_id');
});

test('the quantity must be between 1 and 99', function (mixed $quantity) {
    $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => $quantity])
        ->assertSessionHasErrors('quantity');
})->with([0, -1, 100, 'abc']);

test('update changes the quantity', function () {
    $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 1]);

    $this->patch("/cart/items/{$this->product->id}", ['quantity' => 4])
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('success');

    $this->get('/cart')->assertSee('$35.60');
});

test('update above stock fails', function () {
    $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 1]);

    $this->patch("/cart/items/{$this->product->id}", ['quantity' => 9])
        ->assertSessionHasErrors(['quantity' => 'Only 5 left in stock.']);

    expect(session(CartService::SESSION_KEY))->toBe([$this->product->id => 1]);
});

test('remove takes the product out of the cart', function () {
    $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 2]);

    $this->delete("/cart/items/{$this->product->id}")
        ->assertRedirect(route('cart.index'))
        ->assertSessionHas('success');

    $this->get('/cart')
        ->assertSee('Your cart is empty')
        ->assertDontSee(route('products.show', $this->product));
});

test('an empty cart shows the empty state', function () {
    $this->get('/cart')
        ->assertOk()
        ->assertSee('Your cart is empty')
        ->assertDontSee('Proceed to checkout');
});

test('the navbar badge shows the number of units in the cart', function () {
    $other = Product::factory()->create(['stock' => 10]);

    $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 2]);
    $this->post('/cart/items', ['product_id' => $other->id, 'quantity' => 3]);

    $this->get('/')
        ->assertOk()
        ->assertSee('data-cart-count>5</span>', false);
});

test('the cart drops a product that was deleted after being added', function () {
    $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 2]);

    $this->product->delete();

    $this->get('/cart')
        ->assertOk()
        ->assertSee('Your cart is empty')
        ->assertDontSee(route('products.show', $this->product));

    expect(session(CartService::SESSION_KEY))->toBe([]);
});

test('the cart lowers a quantity when stock dropped and shows a message', function () {
    $this->post('/cart/items', ['product_id' => $this->product->id, 'quantity' => 5]);

    $this->product->update(['stock' => 2]);

    $this->get('/cart')
        ->assertOk()
        ->assertSee('Only 2 of Braided USB-C Cable left')
        ->assertSee('$17.80');
});

test('add returns JSON for AJAX requests', function () {
    $this->postJson('/cart/items', ['product_id' => $this->product->id, 'quantity' => 2])
        ->assertOk()
        ->assertJson([
            'message' => 'Added 2 × Braided USB-C Cable to your cart.',
            'cart_count' => 2,
        ]);

    $this->postJson('/cart/items', ['product_id' => $this->product->id, 'quantity' => 9])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('quantity');
});

test('the product page add to cart form posts to the cart', function () {
    $this->get(route('products.show', $this->product))
        ->assertOk()
        ->assertSee('action="'.route('cart.add').'"', false)
        ->assertDontSee('return false', false);
});
