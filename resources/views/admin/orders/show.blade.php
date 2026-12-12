<x-admin-layout :title="'Order '.$order->number()">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h4 mb-1">
                Order <span class="font-monospace">{{ $order->number() }}</span>
                <x-order-status-badge :status="$order->status" class="fs-6 align-middle" />
            </h1>
            <p class="text-muted mb-0">
                Placed on {{ $order->created_at->format('M j, Y \a\t H:i') }}
                by {{ $order->user?->name ?? 'a deleted user' }}
                @if ($order->user) <span class="small">({{ $order->user->email }})</span> @endif
            </p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-link px-0">
            <i class="bi bi-arrow-left"></i> All orders
        </a>
    </div>

    {{-- Change status --}}
    <div class="card mb-4">
        <div class="card-body">
            @if ($order->status === \App\Enums\OrderStatus::Cancelled)
                <p class="mb-0 text-muted"><i class="bi bi-info-circle"></i> This order is cancelled and its stock was returned. It can't be changed any more.</p>
            @else
                <form method="POST" action="{{ route('admin.orders.update-status', $order) }}"
                      class="d-flex flex-wrap align-items-center gap-2"
                      onsubmit="return this.status.value !== 'cancelled' || confirm('Cancel this order? Its stock will be returned to the shop.');">
                    @csrf
                    @method('PATCH')
                    <label for="status" class="form-label mb-0 fw-semibold">Status</label>
                    <select id="status" name="status" class="form-select w-auto @error('status') is-invalid @enderror">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}" @selected($order->status === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Update status</button>
                    @error('status')
                        <div class="invalid-feedback d-block w-100">{{ $message }}</div>
                    @enderror
                </form>
            @endif
        </div>
    </div>

    @include('orders._details')
</x-admin-layout>
