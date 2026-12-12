<x-app-layout>
    <x-slot:title>My orders</x-slot:title>

    <h1 class="h4 mb-4"><i class="bi bi-receipt"></i> My orders</h1>

    @if ($orders->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-receipt fs-1 text-muted"></i>
                <h2 class="h5 mt-3">No orders yet</h2>
                <p class="text-muted">When you place an order it will show up here.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Start shopping</a>
            </div>
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Order</th>
                            <th>Date</th>
                            <th class="text-center">Items</th>
                            <th>Status</th>
                            <th class="text-end">Total</th>
                            <th class="pe-4"><span class="visually-hidden">Details</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="ps-4 fw-semibold font-monospace">{{ $order->number() }}</td>
                                <td class="text-nowrap">{{ $order->created_at->format('M j, Y') }}</td>
                                <td class="text-center">{{ $order->items_count }}</td>
                                <td><x-order-status-badge :status="$order->status" /></td>
                                <td class="text-end fw-semibold">{{ $order->formattedTotal() }}</td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $orders->links() }}
        </div>
    @endif
</x-app-layout>
