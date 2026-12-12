<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * "My orders" for the logged-in customer.
 */
class OrderController extends Controller
{
    public function index(Request $request): View
    {
        return view('orders.index', [
            'orders' => $request->user()->orders()
                ->withCount('items')
                ->latest()
                ->orderByDesc('id')
                ->paginate(10),
        ]);
    }

    /**
     * OrderPolicy::view() gives a 403 for another customer's order.
     */
    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        return view('orders.show', [
            'order' => $order->load(['items.product', 'promoCode']),
        ]);
    }
}
