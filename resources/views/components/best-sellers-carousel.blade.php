@props(['products'])

{{--
    Hero carousel of the best-selling products (Bootstrap carousel: slides every 5 s,
    pauses on hover, arrows and dots to move by hand).
    Usage: <x-best-sellers-carousel :products="$bestSellers" />, with category and primaryImage eager loaded.
--}}
<section id="best-sellers" class="carousel slide shop-hero hero-carousel rounded-3 mb-4"
         data-bs-ride="carousel" data-bs-interval="5000" aria-label="Best sellers">
    @if ($products->count() > 1)
        <div class="carousel-indicators">
            @foreach ($products as $product)
                <button type="button" data-bs-target="#best-sellers" data-bs-slide-to="{{ $loop->index }}"
                        @class(['active' => $loop->first]) @if ($loop->first) aria-current="true" @endif
                        aria-label="Show {{ $product->name }}"></button>
            @endforeach
        </div>
    @endif

    <div class="carousel-inner">
        @foreach ($products as $product)
            <div @class(['carousel-item', 'active' => $loop->first])>
                <div class="row align-items-center g-4 p-4 p-md-5">
                    <div class="col-12 col-md-7">
                        <span class="badge hero-badge mb-3">
                            <i class="bi bi-fire"></i> #{{ $loop->iteration }} best seller
                        </span>
                        <p class="text-white-50 small mb-1">{{ $product->category->name }}</p>
                        <h2 class="h1 fw-bold mb-3">{{ $product->name }}</h2>
                        <p class="fs-3 fw-bold mb-4">{{ $product->formattedPrice() }}</p>

                        <div class="d-flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('cart.add') }}" data-ajax-cart>
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-light">
                                    <i class="bi bi-cart-plus"></i> Add to cart
                                </button>
                            </form>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-outline-light">View product</a>
                        </div>
                    </div>

                    <div class="col-md-5 d-none d-md-block">
                        <div class="hero-image ratio ratio-1x1">
                            @if ($product->primaryImage)
                                <img src="{{ $product->primaryImage->url }}" alt="{{ $product->name }}" @if (! $loop->first) loading="lazy" @endif>
                            @else
                                <div class="product-image-placeholder" aria-hidden="true"><i class="bi bi-image"></i></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if ($products->count() > 1)
        <button class="carousel-control-prev" type="button" data-bs-target="#best-sellers" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#best-sellers" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    @endif
</section>
