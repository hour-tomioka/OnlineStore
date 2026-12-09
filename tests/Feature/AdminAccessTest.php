<?php

declare(strict_types=1);

use App\Models\Product;
use App\Models\User;

test('guests are redirected to login from the admin area', function () {
    $this->get('/admin')->assertRedirect('/login');
});

test('customers are forbidden from the admin area', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)->get('/admin')->assertForbidden();
});

test('admins can open the admin area', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin')->assertOk();
});

test('admin dashboard shows the customer count', function () {
    $admin = User::factory()->admin()->create();
    User::factory(3)->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertSeeInOrder(['Customers', '3']);
});

test('registering with role=admin still creates a customer', function () {
    $this->post('/register', [
        'name' => 'Sneaky User',
        'email' => 'sneaky@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
    ]);

    expect(User::where('email', 'sneaky@example.com')->first()->isAdmin())->toBeFalse();
});

test('admin dashboard shows product, category and stock counts', function () {
    $admin = User::factory()->admin()->create();
    Product::factory(4)->create(['stock' => 50]);
    Product::factory(2)->lowStock()->create();
    Product::factory()->outOfStock()->create();

    $this->actingAs($admin)
        ->get('/admin')
        ->assertOk()
        ->assertViewHas('productCount', 7)
        ->assertViewHas('categoryCount', 7)
        ->assertViewHas('lowStockCount', 2)
        ->assertViewHas('outOfStockCount', 1)
        ->assertSeeInOrder(['Products', '7', 'Categories', '7', 'Low stock', '2', 'Out of stock', '1']);
});
