<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public'); // ProductSeeder may copy demo photos: keep them out of real storage
    $this->seed([CategorySeeder::class, ProductSeeder::class]);
});

test('a guest can view the catalog and sees seeded product names', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Showing')
        ->assertSee('Clear Magnetic Phone Case')
        ->assertSee('65W USB-C GaN Charger')
        ->assertSee('Power Bank 20,000 mAh, 22.5W')
        ->assertSee('$14.90');
});

test('the catalog shows stock badges', function () {
    $this->get('/')
        ->assertSee('In stock')
        ->assertSee('Only 3 left')
        ->assertSee('Out of stock');
});

test('filtering by category shows only that category\'s products', function () {
    $this->get('/?category=audio')
        ->assertOk()
        ->assertSee('Wireless Earbuds Pro')
        ->assertSee('Over-ear Bluetooth Headphones')
        ->assertDontSee('Leather Wallet Case')
        ->assertDontSee('Power Bank 10,000 mAh')
        ->assertViewHas('products', fn ($products) => $products->total() === 2);
});

test('searching by name finds the product and hides others', function () {
    $this->get('/?q=wallet')
        ->assertOk()
        ->assertSee('Leather Wallet Case')
        ->assertDontSee('Clear Magnetic Phone Case')
        ->assertDontSee('Wireless Earbuds Pro')
        ->assertViewHas('products', fn ($products) => $products->total() === 1);
});

test('search and category filters combine', function () {
    $this->get('/?category=power-banks&q=20,000')
        ->assertSee('Power Bank 20,000 mAh, 22.5W')
        ->assertDontSee('Power Bank 10,000 mAh');
});

test('a search with no matches shows the empty state', function () {
    $this->get('/?q=toaster')
        ->assertOk()
        ->assertSee('No products found')
        ->assertSee('Clear filters');
});

test('sort=price_asc orders cheapest first', function () {
    $this->get('/?sort=price_asc')
        ->assertOk()
        ->assertSeeInOrder([
            'Braided USB-C Cable, 2 m',   // 8.90
            'Clear Magnetic Phone Case',  // 14.90
            'Leather Wallet Case',        // 19.50
        ]);
});

test('sort=price_desc orders most expensive first', function () {
    $this->get('/?sort=price_desc')
        ->assertSeeInOrder([
            'Over-ear Bluetooth Headphones', // 79.00
            'Wireless Earbuds Pro',          // 59.00
        ]);
});

test('an unknown sort value falls back to newest', function () {
    $this->get('/?sort=name;drop table products')
        ->assertOk()
        ->assertViewHas('sort', 'newest');
});

test('the catalog paginates 12 per page and keeps the filters in the page links', function () {
    Product::factory(10)->for(Category::where('slug', 'audio')->sole())->create();

    $this->get('/?category=audio&sort=price_asc')
        ->assertOk()
        ->assertViewHas('products', fn ($products) => $products->count() === 12 && $products->total() === 12);

    Product::factory()->for(Category::where('slug', 'audio')->sole())->create();

    $this->get('/?category=audio&sort=price_asc')
        ->assertSee('category=audio&amp;sort=price_asc&amp;page=2', false);
});

test('the catalog loads categories and images without N+1 queries', function () {
    Product::all()->each(fn (Product $product) => ProductImage::factory()->for($product)->primary()->create());

    DB::enableQueryLog();
    $this->get('/')->assertOk();
    $queryCount = count(DB::getQueryLog());

    Product::factory(4)->create()->each(fn (Product $product) => ProductImage::factory()->for($product)->primary()->create());

    DB::flushQueryLog();
    $this->get('/')->assertOk();

    expect(count(DB::getQueryLog()))->toBe($queryCount);
});

test('the product page shows name, price and stock', function () {
    $product = Product::where('slug', 'power-bank-10000-mah')->sole();

    $this->get("/products/{$product->slug}")
        ->assertOk()
        ->assertSee('Power Bank 10,000 mAh')
        ->assertSee('$24.90')
        ->assertSee('Only 3 left')
        ->assertSee('Power Banks')
        ->assertSee('Add to cart');
});

test('an out of stock product has a disabled add to cart button', function () {
    $this->get('/products/wireless-earbuds-pro')
        ->assertOk()
        ->assertSee('Out of stock')
        ->assertDontSee('Add to cart');
});

test('an unknown product slug returns 404', function () {
    $this->get('/products/does-not-exist')->assertNotFound();
});

test('a product name with a script tag is shown escaped, not executed', function () {
    $product = Product::factory()->create([
        'name' => '<script>alert(1)</script>',
        'slug' => 'xss-test',
    ]);

    $escaped = '&lt;script&gt;alert(1)&lt;/script&gt;';

    $this->get('/')
        ->assertSee($escaped, false)
        ->assertDontSee('<script>alert(1)</script>', false);

    $this->get("/products/{$product->slug}")
        ->assertSee($escaped, false)
        ->assertDontSee('<script>alert(1)</script>', false);
});

test('the navbar search keeps the typed value', function () {
    $this->get('/?q=charger')
        ->assertSee('name="q" value="charger"', false);
});
