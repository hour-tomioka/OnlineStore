<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\ApplyPromoRequest;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;

/**
 * Apply or remove a promo code on the cart page.
 * The checks live in CartService; an invalid code throws a ValidationException,
 * which sends the customer back to the cart with the error under the input.
 */
class CartPromoController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function store(ApplyPromoRequest $request): RedirectResponse
    {
        $promoCode = $this->cart->applyPromo($request->validated('code'));

        return redirect()->route('cart.index')
            ->with('success', "Promo code {$promoCode->code} applied.");
    }

    public function destroy(): RedirectResponse
    {
        $this->cart->removePromo();

        return redirect()->route('cart.index')
            ->with('success', 'Promo code removed.');
    }
}
