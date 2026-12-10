<?php

declare(strict_types=1);

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

// The cart reads products from the database, so these tests need Laravel + a test DB.
uses(TestCase::class, RefreshDatabase::class);

beforeEach(function () {
    $this->cart = app(CartService::class);
});

test('add puts a product in the cart and adds up repeated adds', function () {
    $product = Product::factory()->create(['stock' => 10]);

    expect($this->cart->add($product, 2))->toBe(2)
        ->and($this->cart->add($product, 3))->toBe(5)
        ->and($this->cart->quantityOf($product))->toBe(5);
});

test('add refuses a quantity above stock', function () {
    $product = Product::factory()->create(['stock' => 3]);

    $this->cart->add($product, 4);
})->throws(ValidationException::class, 'Only 3 left in stock.');

test('add counts what is already in the cart against the stock', function () {
    $product = Product::factory()->create(['stock' => 3]);
    $this->cart->add($product, 2);

    expect(fn () => $this->cart->add($product, 2))
        ->toThrow(ValidationException::class, 'Only 3 left in stock (you already have 2 in your cart).');
    expect($this->cart->quantityOf($product))->toBe(2);
});

test('add refuses an out of stock product', function () {
    $product = Product::factory()->outOfStock()->create();

    $this->cart->add($product, 1);
})->throws(ValidationException::class, 'is out of stock');

test('update sets the quantity and is capped at stock', function () {
    $product = Product::factory()->create(['stock' => 5]);
    $this->cart->add($product, 1);

    $this->cart->update($product, 4);
    expect($this->cart->quantityOf($product))->toBe(4);

    expect(fn () => $this->cart->update($product, 6))
        ->toThrow(ValidationException::class, 'Only 5 left in stock.');
    expect($this->cart->quantityOf($product))->toBe(4);
});

test('remove and clear empty the cart', function () {
    $first = Product::factory()->create();
    $second = Product::factory()->create();
    $this->cart->add($first, 1);
    $this->cart->add($second, 1);

    $this->cart->remove($first);
    expect($this->cart->quantityOf($first))->toBe(0)
        ->and($this->cart->count())->toBe(1);

    $this->cart->clear();
    expect($this->cart->isEmpty())->toBeTrue()
        ->and($this->cart->count())->toBe(0);
});

test('count is the total number of units and subtotal uses current prices', function () {
    $cable = Product::factory()->create(['price' => '8.90', 'stock' => 50]);
    $charger = Product::factory()->create(['price' => '29.00', 'stock' => 50]);

    $this->cart->add($cable, 3);
    $this->cart->add($charger, 1);

    expect($this->cart->count())->toBe(4)
        ->and($this->cart->subtotal())->toBe(55.70);

    // Price changed in the admin: the cart follows the database, not the session.
    $charger->update(['price' => '25.00']);

    expect($this->cart->subtotal())->toBe(51.70);
});

test('the session only stores product ids and quantities', function () {
    $product = Product::factory()->create(['price' => '10.00']);
    $this->cart->add($product, 2);

    expect(session(CartService::SESSION_KEY))->toBe([$product->id => 2]);
});

test('items lowers a quantity that is now above stock and says so', function () {
    $product = Product::factory()->create(['name' => 'Power Bank', 'stock' => 10]);
    $this->cart->add($product, 8);

    $product->update(['stock' => 3]);
    $items = $this->cart->items();

    expect($items->sole()->quantity)->toBe(3)
        ->and($this->cart->quantityOf($product))->toBe(3)
        ->and(session('status'))->toContain('Only 3 of Power Bank left');
});

test('items drops a product that was deleted, silently', function () {
    $kept = Product::factory()->create();
    $deleted = Product::factory()->create();
    $this->cart->add($kept, 1);
    $this->cart->add($deleted, 2);

    $deleted->delete();

    expect($this->cart->items())->toHaveCount(1)
        ->and(session(CartService::SESSION_KEY))->toBe([$kept->id => 1])
        ->and(session('status'))->toBeNull();
});

test('count does not change the cart in the session', function () {
    $product = Product::factory()->create(['stock' => 10]);
    $this->cart->add($product, 8);
    $product->update(['stock' => 3]);

    expect($this->cart->count())->toBe(3)
        ->and(session(CartService::SESSION_KEY))->toBe([$product->id => 8]);
});
