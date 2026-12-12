<?php

declare(strict_types=1);

use App\Models\Category;
use App\Models\Product;
use App\Models\User;

test('the sidebar lists every category with its product count and link', function () {
    $audio = Category::factory()->create(['name' => 'Audio', 'slug' => 'audio']);
    Product::factory()->count(2)->for($audio)->create();
    Category::factory()->create(['name' => 'Computers', 'slug' => 'computers']);

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSeeInOrder(['Categories', 'Audio', '2', 'Computers', '0'])
        ->assertSee('href="'.route('home', ['category' => 'audio']).'"', false)
        ->assertSee('bi-headphones', false)
        ->assertSee('bi-laptop', false);
});

test('the chosen category is marked as the current page', function () {
    Category::factory()->create(['name' => 'Audio', 'slug' => 'audio']);
    Category::factory()->create(['name' => 'Computers', 'slug' => 'computers']);

    $html = $this->get(route('home', ['category' => 'audio']))
        ->assertOk()
        ->assertSee('in <strong class="text-body">Audio</strong>', false)
        ->getContent();

    expect($html)
        ->toMatch('/category=audio"[^>]*class="[^"]*\bactive\b[^"]*"[^>]*aria-current="page"/')
        ->not->toMatch('/category=computers"[^>]*\bactive\b/');
});

test('guests see sign in and create account, but no account links', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Sign in')
        ->assertSee(route('register'))
        ->assertSee('Help')
        ->assertDontSee('Sign out')
        ->assertDontSee('My orders')
        ->assertDontSee('Settings');
});

test('signed-in customers see their account, my orders, settings and sign out', function () {
    $customer = User::factory()->create(['name' => 'Sok Dara']);

    $this->actingAs($customer)
        ->get(route('home'))
        ->assertOk()
        ->assertSeeInOrder(['My orders', 'Categories', 'Help', 'Settings', 'Sok Dara', 'Your account', 'Sign out'])
        ->assertSee(route('profile.edit'))
        ->assertDontSee('Sign in')
        ->assertDontSee(route('admin.dashboard'));
});

test('admins also see the admin link', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('home'))
        ->assertOk()
        ->assertSee(route('admin.dashboard'));
});

test('the help page is public and explains every order status', function () {
    $this->get(route('help'))
        ->assertOk()
        ->assertSee('How do I place an order?')
        ->assertSee('Shipping is free on every order.')
        ->assertSeeInOrder(['Pending', 'Paid', 'Shipped', 'Cancelled'])
        ->assertSee('Your order is on its way.');
});

test('categories get an icon that matches their name', function (string $name, string $icon) {
    expect(Category::factory()->make(['name' => $name])->icon())->toBe($icon);
})->with([
    ['Phone Cases', 'phone-flip'],
    ['Chargers & Cables', 'plug'],
    ['Audio', 'headphones'],
    ['Power Banks', 'battery-charging'],
    ['Smartphones', 'phone'],
    ['Computers', 'laptop'],
    ['Electronics', 'cpu'],
    ['Garden', 'tag'],
]);
