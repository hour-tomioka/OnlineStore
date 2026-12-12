<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\InsufficientStockException;
use App\Exceptions\PromoCodeUnavailableException;
use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Behind the 'auth' middleware: guests are sent to /login and come back here
 * afterwards (the session cart survives the login).
 */
class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function create(Request $request): View|RedirectResponse
    {
        $items = $this->cart->items(); // first: this also repairs the cart

        if ($items->isEmpty()) {
            return $this->emptyCartRedirect();
        }

        return view('checkout.create', [
            'items' => $items,
            'subtotal' => $this->cart->subtotal(),
            'promoCode' => $this->cart->promoCode(),
            'discount' => $this->cart->discount(),
            'total' => $this->cart->total(),
            'user' => $request->user(),
        ]);
    }

    public function store(CheckoutRequest $request, CheckoutService $checkout): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return $this->emptyCartRedirect();
        }

        try {
            $order = $checkout->placeOrder($request->user(), $request->validated());
        } catch (InsufficientStockException $exception) {
            return redirect()->route('cart.index')->with('error', $exception->getMessage());
        } catch (PromoCodeUnavailableException $exception) {
            $this->cart->removePromo();

            return redirect()->route('checkout.create')->withInput()->with('error', $exception->getMessage());
        }

        return redirect()->route('orders.show', $order)
            ->with('success', "Thank you! Your order {$order->number()} has been placed.");
    }

    private function emptyCartRedirect(): RedirectResponse
    {
        return redirect()->route('cart.index')
            ->with('error', 'Your cart is empty. Add something before checking out.');
    }
}
