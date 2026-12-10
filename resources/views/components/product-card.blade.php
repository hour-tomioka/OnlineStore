@props(['product'])

{{-- One product in the shop grid. Expects category and primaryImage to be eager loaded. --}}
<div class="card product-card h-100">
    <a href="{{ route('products.show', $product) }}" class="ratio ratio-1x1 product-card-image">
        @if ($product->primaryImage)
            <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="product-image-placeholder" aria-hidden="true"><i class="bi bi-image"></i></div>
        @endif
    </a>

    <div class="card-body d-flex flex-column p-3">
        <p class="text-muted small mb-1">{{ $product->category->name }}</p>
        <h2 class="h6 mb-2">
            <a href="{{ route('products.show', $product) }}" class="text-reset text-decoration-none stretched-link">
                {{ $product->name }}
            </a>
        </h2>
        <div class="mt-auto d-flex justify-content-between align-items-center gap-2">
            <span class="fw-bold">{{ $product->formattedPrice() }}</span>
            <x-stock-badge :product="$product" />
        </div>

        {{-- Sits above the card's stretched link so it stays clickable --}}
        <form method="POST" action="{{ route('cart.add') }}" data-ajax-cart class="card-cart-form mt-2">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="quantity" value="1">
            <button type="submit" class="btn btn-sm btn-outline-primary w-100" @disabled(! $product->isInStock())>
                <i class="bi bi-cart-plus"></i> {{ $product->isInStock() ? 'Add to cart' : 'Sold out' }}
            </button>
        </form>
    </div>
</div>
