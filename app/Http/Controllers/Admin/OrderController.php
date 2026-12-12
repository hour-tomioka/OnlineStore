<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $status = OrderStatus::tryFrom($request->string('status')->toString()); // unknown value = no filter

        $orders = Order::query()
            ->with('user')
            ->withCount('items')
            ->withStatus($status)
            ->search($search)
            ->latest()
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'search' => $search,
            'status' => $status,
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load(['user', 'items.product', 'promoCode']),
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order, OrderService $orders): RedirectResponse
    {
        $newStatus = $request->enum('status', OrderStatus::class);
        $order = $orders->changeStatus($order, $newStatus);

        $message = $newStatus === OrderStatus::Cancelled
            ? "Order {$order->number()} cancelled and its stock returned."
            : "Order {$order->number()} is now {$newStatus->label()}.";

        return redirect()->route('admin.orders.show', $order)->with('success', $message);
    }
}
