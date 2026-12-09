<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');

    $this->admin = User::factory()->admin()->create();
    $this->category = Category::factory()->create();
});

/**
 * @param  array<string, mixed>  $overrides
 * @return array<string, mixed>
 */
function validProduct(Category $category, array $overrides = []): array
{
    return [
        'category_id' => $category->id,
        'name' => 'Wireless Charger',
        'description' => 'Charges your phone without a cable.',
        'price' => '25.50',
        'stock' => 10,
        ...$overrides,
    ];
}

test('customers get 403 on the product admin pages', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)->get('/admin/products')->assertForbidden();
    $this->actingAs($customer)->post('/admin/products', validProduct($this->category))->assertForbidden();

    expect(Product::count())->toBe(0);
});

test('guests are sent to the login page', function () {
    $this->get('/admin/products')->assertRedirect('/login');
});

test('admin can create a product with an image', function () {
    $response = $this->actingAs($this->admin)->post('/admin/products', validProduct($this->category, [
        'images' => [
            UploadedFile::fake()->image('front.jpg'),
            UploadedFile::fake()->image('back.png'),
        ],
    ]));

    $response->assertRedirect(route('admin.products.index'))->assertSessionHas('success');

    $product = Product::with('images')->sole();

    expect($product->name)->toBe('Wireless Charger')
        ->and($product->slug)->toBe('wireless-charger')
        ->and($product->price)->toBe('25.50')
        ->and($product->images)->toHaveCount(2)
        ->and($product->images->where('is_primary', true))->toHaveCount(1)
        ->and($product->images->first()->is_primary)->toBeTrue();

    foreach ($product->images as $image) {
        expect($image->path)->toStartWith('products/')
            ->not->toContain('front')
            ->not->toContain('back');
        Storage::disk('public')->assertExists($image->path);
    }
});

test('a second product with the same name gets a unique slug', function () {
    Product::factory()->create(['name' => 'Wireless Charger', 'slug' => 'wireless-charger']);

    $this->actingAs($this->admin)->post('/admin/products', validProduct($this->category));

    expect(Product::latest('id')->first()->slug)->toBe('wireless-charger-2');
});

test('product validation fails', function (array $overrides, string $field) {
    $this->actingAs($this->admin)
        ->post('/admin/products', validProduct($this->category, $overrides))
        ->assertSessionHasErrors($field);

    expect(Product::count())->toBe(0);
})->with([
    'missing name' => [['name' => ''], 'name'],
    'missing price' => [['price' => ''], 'price'],
    'negative price' => [['price' => '-1'], 'price'],
    'negative stock' => [['stock' => -1], 'stock'],
    'unknown category' => [['category_id' => 9999], 'category_id'],
]);

test('a .php upload is rejected', function () {
    $this->actingAs($this->admin)
        ->post('/admin/products', validProduct($this->category, [
            'images' => [UploadedFile::fake()->create('shell.php', 1, 'application/x-php')],
        ]))
        ->assertSessionHasErrors('images.0');

    expect(Product::count())->toBe(0);
    expect(Storage::disk('public')->allFiles())->toBeEmpty();
});

test('an image larger than 2 MB is rejected', function () {
    $this->actingAs($this->admin)
        ->post('/admin/products', validProduct($this->category, [
            'images' => [UploadedFile::fake()->image('huge.jpg')->size(2049)],
        ]))
        ->assertSessionHasErrors('images.0');
});

test('more than 4 images in total is rejected', function () {
    $product = Product::factory()->for($this->category)->create();
    ProductImage::factory(3)->for($product)->create();

    $this->actingAs($this->admin)
        ->put("/admin/products/{$product->id}", validProduct($this->category, [
            'images' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ]))
        ->assertSessionHasErrors('images');

    expect($product->images()->count())->toBe(3);
});

test('admin can update a product', function () {
    $product = Product::factory()->for($this->category)->create(['name' => 'Old name']);

    $this->actingAs($this->admin)
        ->put("/admin/products/{$product->id}", validProduct($this->category, ['name' => 'New name', 'stock' => 3]))
        ->assertRedirect(route('admin.products.edit', $product))
        ->assertSessionHas('success');

    expect($product->fresh())
        ->name->toBe('New name')
        ->slug->toBe('new-name')
        ->stock->toBe(3);
});

test('deleting a product removes its image files', function () {
    $this->actingAs($this->admin)->post('/admin/products', validProduct($this->category, [
        'images' => [UploadedFile::fake()->image('front.jpg')],
    ]));
    $product = Product::sole();
    $path = $product->images()->sole()->path;
    Storage::disk('public')->assertExists($path);

    $this->actingAs($this->admin)
        ->delete("/admin/products/{$product->id}")
        ->assertRedirect(route('admin.products.index'))
        ->assertSessionHas('success');

    expect(Product::count())->toBe(0)
        ->and(ProductImage::count())->toBe(0);
    Storage::disk('public')->assertMissing($path);
});

test('a product that is part of an order cannot be deleted', function () {
    $product = OrderItem::factory()->create()->product;

    $this->actingAs($this->admin)
        ->delete("/admin/products/{$product->id}")
        ->assertSessionHas('error');

    expect($product->fresh())->not->toBeNull();
});

test('removing the main image deletes its file and promotes the next image', function () {
    $this->actingAs($this->admin)->post('/admin/products', validProduct($this->category, [
        'images' => [UploadedFile::fake()->image('first.jpg'), UploadedFile::fake()->image('second.jpg')],
    ]));
    [$first, $second] = ProductImage::orderBy('id')->get();

    $this->actingAs($this->admin)
        ->delete("/admin/product-images/{$first->id}")
        ->assertRedirect(route('admin.products.edit', $first->product_id));

    Storage::disk('public')->assertMissing($first->path);
    Storage::disk('public')->assertExists($second->path);
    expect(ProductImage::count())->toBe(1)
        ->and($second->fresh()->is_primary)->toBeTrue();
});

test('the product list searches by name and shows stock badges', function () {
    Product::factory()->for($this->category)->create(['name' => 'Leather Wallet Case', 'stock' => 3]);
    Product::factory()->for($this->category)->create(['name' => 'Wireless Earbuds', 'stock' => 0]);
    Product::factory()->for($this->category)->create(['name' => 'Wallet Strap', 'stock' => 50]);

    $this->actingAs($this->admin)
        ->get('/admin/products?search=wallet')
        ->assertOk()
        ->assertSee('Leather Wallet Case')
        ->assertSee('Only 3 left')
        ->assertSee('Wallet Strap')
        ->assertSee('In stock')
        ->assertDontSee('Wireless Earbuds');

    $this->actingAs($this->admin)
        ->get('/admin/products')
        ->assertSee('Out of stock');
});

test('the product list shows 10 products per page', function () {
    Product::factory(11)->for($this->category)->create();

    $this->actingAs($this->admin)
        ->get('/admin/products')
        ->assertOk()
        ->assertViewHas('products', fn ($products) => $products->count() === 10 && $products->total() === 11);
});

test('admin can open the create and edit forms', function () {
    $product = Product::factory()->for($this->category)->create();

    $this->actingAs($this->admin)->get('/admin/products/create')->assertOk();
    $this->actingAs($this->admin)->get("/admin/products/{$product->id}/edit")->assertOk()->assertSee($product->name);
});
