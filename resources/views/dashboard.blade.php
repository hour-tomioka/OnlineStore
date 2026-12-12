<x-app-layout>
    <x-slot:title>My account</x-slot:title>

    <x-slot name="header">
        <h1 class="h4 mb-0"><i class="bi bi-person-circle"></i> My account</h1>
    </x-slot>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5">Welcome back, {{ auth()->user()->name }}!</h2>
            <p class="text-muted mb-3">You are logged in as {{ auth()->user()->email }}.</p>

            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil"></i> Edit profile
            </a>
        </div>
    </div>

    {{-- The latest orders ($latestOrders from AccountController) --}}
    <div class="card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 mb-0">Latest orders</h2>
                @if ($latestOrders->isNotEmpty())
                    <a href="{{ route('orders.index') }}" class="small">See all orders <i class="bi bi-arrow-right"></i></a>
                @endif
            </div>

            @forelse ($latestOrders as $order)
                <a href="{{ route('orders.show', $order) }}"
                   class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 border-top text-reset text-decoration-none">
                    <span>
                        <span class="fw-semibold font-monospace">{{ $order->number() }}</span>
                        <span class="text-muted small ms-2">{{ $order->created_at->format('M j, Y') }}</span>
                    </span>
                    <span class="d-flex align-items-center gap-3">
                        <x-order-status-badge :status="$order->status" />
                        <span class="fw-semibold">{{ $order->formattedTotal() }}</span>
                    </span>
                </a>
            @empty
                <p class="text-muted mb-0">You haven't placed any orders yet.
                    <a href="{{ route('home') }}">Start shopping</a></p>
            @endforelse
        </div>
    </div>
</x-app-layout>
