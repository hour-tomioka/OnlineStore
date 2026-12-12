<x-app-layout>
    <x-slot:title>Order {{ $order->number() }}</x-slot:title>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">
                Order <span class="font-monospace">{{ $order->number() }}</span>
                <x-order-status-badge :status="$order->status" class="fs-6 align-middle" />
            </h1>
            <p class="text-muted mb-0">Placed on {{ $order->created_at->format('M j, Y \a\t H:i') }}</p>
        </div>
        <a href="{{ route('orders.index') }}" class="btn btn-link px-0">
            <i class="bi bi-arrow-left"></i> My orders
        </a>
    </div>

    @include('orders._details')
</x-app-layout>
