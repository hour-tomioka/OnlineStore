<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Product;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

test('customers get 403 on the category admin pages', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)->get('/admin/categories')->assertForbidden();
    $this->actingAs($customer)->post('/admin/categories', ['name' => 'Cables'])->assertForbidden();

    expect(Category::count())->toBe(0);
});

test('admin can create a category and the slug comes from the name', function () {
    $this->actingAs($this->admin)
        ->post('/admin/categories', ['name' => 'Chargers & Cables'])
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success');

    expect(Category::sole())
        ->name->toBe('Chargers & Cables')
        ->slug->toBe('chargers-cables');
});

test('category validation fails', function (string $name) {
    Category::factory()->create(['name' => 'Audio']);

    $this->actingAs($this->admin)
        ->post('/admin/categories', ['name' => $name])
        ->assertSessionHasErrors('name');
})->with([
    'missing name' => [''],
    'longer than 100 characters' => [str_repeat('a', 101)],
    'duplicate name' => ['Audio'],
]);

test('admin can rename a category, keeping its own name allowed', function () {
    $category = Category::factory()->create(['name' => 'Audio']);

    $this->actingAs($this->admin)
        ->put("/admin/categories/{$category->id}", ['name' => 'Audio'])
        ->assertSessionHasNoErrors();

    $this->actingAs($this->admin)
        ->put("/admin/categories/{$category->id}", ['name' => 'Headphones'])
        ->assertRedirect(route('admin.categories.index'));

    expect($category->fresh())
        ->name->toBe('Headphones')
        ->slug->toBe('headphones');
});

test('admin can delete an empty category', function () {
    $category = Category::factory()->create();

    $this->actingAs($this->admin)
        ->delete("/admin/categories/{$category->id}")
        ->assertSessionHas('success');

    expect(Category::count())->toBe(0);
});

test('a category that still has products cannot be deleted', function () {
    $category = Category::factory()->create();
    Product::factory()->for($category)->create();

    $this->actingAs($this->admin)
        ->delete("/admin/categories/{$category->id}")
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('error');

    expect($category->fresh())->not->toBeNull()
        ->and(Product::count())->toBe(1);
});

test('the category list shows product counts', function () {
    $category = Category::factory()->create(['name' => 'Power Banks', 'slug' => 'power-banks']);
    Product::factory(2)->for($category)->create();

    $this->actingAs($this->admin)
        ->get('/admin/categories')
        ->assertOk()
        ->assertSeeInOrder(['Power Banks', 'power-banks', '2']);
});
