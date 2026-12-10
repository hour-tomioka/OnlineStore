<?php

declare(strict_types=1);

use App\Enums\PromoType;
use App\Models\PromoCode;
use App\Models\User;

beforeEach(function () {
    $this->admin = User::factory()->admin()->create();
});

/**
 * @return array<string, mixed>
 */
function validPromoCode(array $overrides = []): array
{
    return [
        'code' => 'SAVE10',
        'type' => 'percent',
        'value' => '10',
        'min_subtotal' => '',
        'max_uses' => '',
        'expires_at' => '',
        'is_active' => '1',
        ...$overrides,
    ];
}

test('customers get 403 on the promo code admin pages', function () {
    $customer = User::factory()->create();
    $promoCode = PromoCode::factory()->create();

    $this->actingAs($customer)->get(route('admin.promo-codes.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.promo-codes.edit', $promoCode))->assertForbidden();
    $this->actingAs($customer)->post(route('admin.promo-codes.store'), validPromoCode())->assertForbidden();
    $this->actingAs($customer)->delete(route('admin.promo-codes.destroy', $promoCode))->assertForbidden();

    expect(PromoCode::count())->toBe(1);
});

test('admin can create a promo code and it is saved in uppercase', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.promo-codes.store'), validPromoCode(['code' => 'welcome5', 'type' => 'fixed', 'value' => '5', 'min_subtotal' => '30']))
        ->assertRedirect(route('admin.promo-codes.index'))
        ->assertSessionHas('success');

    $promoCode = PromoCode::sole();

    expect($promoCode->value)->toBe('5.00'); // ->value is a Pest keyword, so check it on its own
    expect($promoCode)
        ->code->toBe('WELCOME5')
        ->type->toBe(PromoType::Fixed)
        ->min_subtotal->toBe('30.00')
        ->max_uses->toBeNull()
        ->is_active->toBeTrue();

    $this->actingAs($this->admin)->get(route('admin.promo-codes.index'))->assertOk()->assertSee('WELCOME5');
});

test('promo code validation fails', function (array $overrides, string $field) {
    PromoCode::factory()->create(['code' => 'TAKEN']);

    $this->actingAs($this->admin)
        ->post(route('admin.promo-codes.store'), validPromoCode($overrides))
        ->assertSessionHasErrors($field);

    expect(PromoCode::count())->toBe(1);
})->with([
    'percent over 100' => [['value' => '150'], 'value'],
    'fixed of zero' => [['type' => 'fixed', 'value' => '0'], 'value'],
    'duplicate code (any case)' => [['code' => 'taken'], 'code'],
    'code with a space' => [['code' => 'SAVE 10'], 'code'],
    'unknown type' => [['type' => 'free'], 'type'],
]);

test('admin can edit a promo code and keep its own code', function () {
    $promoCode = PromoCode::factory()->percent(10)->create(['code' => 'SAVE10']);

    $this->actingAs($this->admin)
        ->put(route('admin.promo-codes.update', $promoCode), validPromoCode(['value' => '15', 'is_active' => '0']))
        ->assertRedirect(route('admin.promo-codes.index'))
        ->assertSessionHasNoErrors();

    $promoCode->refresh();

    expect($promoCode->value)->toBe('15.00');
    expect($promoCode->is_active)->toBeFalse();
});

test('admin can delete a promo code', function () {
    $promoCode = PromoCode::factory()->create();

    $this->actingAs($this->admin)
        ->delete(route('admin.promo-codes.destroy', $promoCode))
        ->assertRedirect(route('admin.promo-codes.index'));

    expect(PromoCode::count())->toBe(0);
});
