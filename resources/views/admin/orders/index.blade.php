<x-admin-layout title="Orders">
    <h1 class="h4 mb-4"><i class="bi bi-receipt"></i> Orders</h1>

    {{-- Filter by status + search (GET, so both stay in the URL while paging) --}}
    <form method="GET" action="{{ route('admin.orders.index') }}" class="d-flex flex-wrap gap-2 mb-3" role="search">
        <select name="status" class="form-select w-auto" aria-label="Filter by status" onchange="this.form.submit()">
            <option value="">All statuses</option>
            @foreach ($statuses as $option)
                <option value="{{ $option->value }}" @selected($status === $option)>{{ $option->label() }}</option>
            @endforeach
        </select>

        <div class="input-group search-pill flex-grow-1 w-auto">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="search" name="search" value="{{ $search }}" class="form-control"
                   placeholder="Order number or customer" aria-label="Search by order number or customer">
            <button type="submit" class="btn btn-outline-primary">Search</button>
            @if ($search !== '' || $status !== null)
                <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Clear</a>
            @endif
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Order</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th class="text-center">Items</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td class="ps-4 fw-semibold font-monospace">{{ $order->number() }}</td>
                            <td>
                                {{ $order->user?->name ?? $order->shipping_name }}
                                @if ($order->user)
                                    <div class="small text-muted">{{ $order->user->email }}</div>
                                @endif
                            </td>
                            <td class="small text-nowrap">{{ $order->created_at->format('M j, Y H:i') }}</td>
                            <td class="text-center">{{ $order->items_count }}</td>
                            <td><x-order-status-badge :status="$order->status" /></td>
                            <td class="text-end fw-semibold">{{ $order->formattedTotal() }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-eye"></i> View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                @if ($search !== '' || $status !== null)
                                    No orders match your filters.
                                @else
                                    No orders yet.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</x-admin-layout>
