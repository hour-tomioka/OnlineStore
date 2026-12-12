{{-- Items, money and shipping of one order. Used by orders/show (customer) and admin/orders/show. --}}
<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Product</th>
                            <th class="text-end">Unit price</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end pe-4">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="ps-4 fw-semibold">{{ $item->product->name }}</td>
                                {{-- unit_price is the price paid, even if the product price changed later --}}
                                <td class="text-end text-nowrap">${{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="text-center">× {{ $item->quantity }}</td>
                                <td class="text-end pe-4 text-nowrap">${{ number_format($item->subtotal(), 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="card-body border-top px-4">
                <dl class="row mb-0">
                    <dt class="col-7 fw-normal text-muted">Subtotal</dt>
                    <dd class="col-5 text-end">${{ number_format((float) $order->subtotal, 2) }}</dd>

                    @if ((float) $order->discount > 0)
                        <dt class="col-7 fw-normal text-success">
                            Discount {{ $order->promoCode ? '('.$order->promoCode->code.')' : '' }}
                        </dt>
                        <dd class="col-5 text-end text-success">−${{ number_format((float) $order->discount, 2) }}</dd>
                    @endif

                    <dt class="col-7 fw-normal text-muted">Shipping</dt>
                    <dd class="col-5 text-end">Free</dd>

                    <dt class="col-7 fs-5">Total</dt>
                    <dd class="col-5 text-end fs-5 fw-bold text-primary mb-0">{{ $order->formattedTotal() }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <h2 class="h6 text-muted text-uppercase small mb-3">Shipping to</h2>
                <p class="fw-semibold mb-1">{{ $order->shipping_name }}</p>
                <p class="mb-1"><i class="bi bi-telephone text-muted"></i> {{ $order->shipping_phone }}</p>
                <p class="mb-0" style="white-space: pre-line;">{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>
</div>
