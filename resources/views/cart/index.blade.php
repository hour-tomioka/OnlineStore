<x-app-layout>
    <x-slot:title>Your cart</x-slot:title>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h4 mb-0"><i class="bi bi-cart3"></i> Your cart</h1>
        <a href="{{ route('home') }}" class="btn btn-link px-0">
            <i class="bi bi-arrow-left"></i> Continue shopping
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            @foreach ($errors->all() as $message)
                <div>{{ $message }}</div>
            @endforeach
        </div>
    @endif

    @if ($items->isEmpty())
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-cart-x fs-1 text-muted"></i>
                <h2 class="h5 mt-3">Your cart is empty</h2>
                <p class="text-muted">Find something you like in the shop.</p>
                <a href="{{ route('home') }}" class="btn btn-primary">Start shopping</a>
            </div>
        </div>
    @else
        <div class="row g-4">
            {{-- Cart lines --}}
            <div class="col-12 col-lg-8">
                <div class="card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 cart-table">
                            <thead>
                                <tr>
                                    <th class="ps-4" colspan="2">Product</th>
                                    <th class="text-end">Price</th>
                                    <th>Quantity</th>
                                    <th class="text-end">Total</th>
                                    <th class="pe-4"><span class="visually-hidden">Remove</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td class="ps-4" style="width: 72px;">
                                            @if ($item->product->primaryImage)
                                                <img src="{{ $item->product->primaryImage->url }}" alt="{{ $item->product->name }}" class="product-thumb">
                                            @else
                                                <div class="product-thumb product-thumb-empty"><i class="bi bi-image"></i></div>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('products.show', $item->product) }}" class="fw-semibold text-reset text-decoration-none">
                                                {{ $item->product->name }}
                                            </a>
                                            <div><x-stock-badge :product="$item->product" /></div>
                                        </td>
                                        <td class="text-end text-nowrap">{{ $item->product->formattedPrice() }}</td>
                                        <td>
                                            <form method="POST" action="{{ route('cart.update', $item->product) }}" class="d-flex gap-1 cart-qty-form">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}"
                                                       min="1" max="{{ min(99, $item->product->stock) }}"
                                                       class="form-control form-control-sm"
                                                       aria-label="Quantity of {{ $item->product->name }}">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Update</button>
                                            </form>
                                        </td>
                                        <td class="text-end fw-semibold text-nowrap">{{ $item->formattedLineTotal() }}</td>
                                        <td class="pe-4 text-end">
                                            <form method="POST" action="{{ route('cart.remove', $item->product) }}"
                                                  onsubmit="return confirm('Remove this product from your cart?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Remove {{ $item->product->name }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Summary --}}
            <div class="col-12 col-lg-4">
                <div class="card">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-3">Order summary</h2>
                        <dl class="row mb-0">
                            <dt class="col-6 fw-normal text-muted">Subtotal</dt>
                            <dd class="col-6 text-end" data-cart-subtotal>${{ number_format($subtotal, 2) }}</dd>
                            <dt class="col-6 fw-normal text-muted">Shipping</dt>
                            <dd class="col-6 text-end">Free</dd>
                        </dl>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-semibold">Total</span>
                            <span class="fs-4 fw-bold text-primary" data-cart-total>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <a href="{{ url('/checkout') }}" class="btn btn-primary btn-lg w-100">
                            Proceed to checkout <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
