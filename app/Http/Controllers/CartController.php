<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        $items = $this->cart->items(); // first: this also repairs the cart

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $this->cart->subtotal(),
            'promoCode' => $this->cart->promoCode(),
            'discount' => $this->cart->discount(),
            'total' => $this->cart->total(),
        ]);
    }

    /**
     * Returns JSON for AJAX requests (resources/js/cart.js) and a redirect for normal forms.
     * Stock errors are thrown by CartService as a ValidationException, which Laravel turns
     * into a 422 JSON response for AJAX requests and a redirect with errors otherwise.
     */
    public function add(AddToCartRequest $request): RedirectResponse|JsonResponse
    {
        $product = Product::findOrFail($request->integer('product_id'));
        $quantity = $request->integer('quantity');

        $this->cart->add($product, $quantity);

        $message = "Added {$quantity} × {$product->name} to your cart.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'count' => $this->cart->count(),
                'subtotal' => $this->cart->formattedSubtotal(),
            ]);
        }

        return back()->with('success', $message);
    }

    public function update(UpdateCartRequest $request, Product $product): RedirectResponse
    {
        $this->cart->update($product, $request->integer('quantity'));

        return redirect()->route('cart.index')
            ->with('success', "Updated the quantity of {$product->name}.");
    }

    public function remove(Product $product): RedirectResponse
    {
        $this->cart->remove($product);

        return redirect()->route('cart.index')
            ->with('success', "Removed {$product->name} from your cart.");
    }
}
