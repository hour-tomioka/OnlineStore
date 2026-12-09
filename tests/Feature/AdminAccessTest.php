<?php

declare(strict_types=1);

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
