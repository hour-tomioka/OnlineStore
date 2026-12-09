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
    </div>
</div>
