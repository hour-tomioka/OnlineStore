<x-app-layout>
    <x-slot:title>Checkout</x-slot:title>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h4 mb-0"><i class="bi bi-bag-check"></i> Checkout</h1>
        <a href="{{ route('cart.index') }}" class="btn btn-link px-0">
            <i class="bi bi-arrow-left"></i> Back to cart
        </a>
    </div>

    <div class="row g-4">
        {{-- Shipping details --}}
        <div class="col-12 col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Shipping details</h2>

                    <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
                        @csrf

                        <div class="mb-3">
                            <label for="shipping_name" class="form-label">Full name</label>
                            <input id="shipping_name" type="text" name="shipping_name" maxlength="255" required autocomplete="name"
                                   value="{{ old('shipping_name', $user->name) }}"
                                   class="form-control @error('shipping_name') is-invalid @enderror">
                            @error('shipping_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="shipping_phone" class="form-label">Phone number</label>
                            <input id="shipping_phone" type="tel" name="shipping_phone" maxlength="30" required autocomplete="tel"
                                   value="{{ old('shipping_phone') }}" placeholder="e.g. 012 345 678"
                                   class="form-control @error('shipping_phone') is-invalid @enderror">
                            @error('shipping_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-0">
                            <label for="shipping_address" class="form-label">Delivery address</label>
                            <textarea id="shipping_address" name="shipping_address" rows="3" maxlength="1000" required autocomplete="street-address"
                                      class="form-control @error('shipping_address') is-invalid @enderror">{{ old('shipping_address') }}</textarea>
                            @error('shipping_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Order summary (prices are recalculated on the server when the order is placed) --}}
        <div class="col-12 col-lg-5">
            <div class="card">
                <div class="card-body p-4">
                    <h2 class="h5 mb-3">Order summary</h2>

                    <ul class="list-unstyled mb-3">
                        @foreach ($items as $item)
                            <li class="d-flex justify-content-between gap-3 py-2 border-bottom">
                                <span>
                                    {{ $item->product->name }}
                                    <span class="text-muted small d-block">{{ $item->quantity }} × {{ $item->product->formattedPrice() }}</span>
                                </span>
                                <span class="fw-semibold text-nowrap">{{ $item->formattedLineTotal() }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="row mb-0">
                        <dt class="col-6 fw-normal text-muted">Subtotal</dt>
                        <dd class="col-6 text-end">${{ number_format($subtotal, 2) }}</dd>

                        @if ($promoCode)
                            <dt class="col-7 fw-normal text-success">{{ $promoCode->code }} ({{ $promoCode->formattedValue() }})</dt>
                            <dd class="col-5 text-end text-success">−${{ number_format($discount, 2) }}</dd>
                        @endif

                        <dt class="col-6 fw-normal text-muted">Shipping</dt>
                        <dd class="col-6 text-end">Free</dd>
                    </dl>

                    <hr>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold">Total</span>
                        <span class="fs-4 fw-bold text-primary">${{ number_format($total, 2) }}</span>
                    </div>

                    <button type="submit" form="checkout-form" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-lock"></i> Place order
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
