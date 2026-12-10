<x-app-layout>
    <x-slot:title>{{ $product->name }}</x-slot:title>

    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Shop</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('home', ['category' => $product->category->slug]) }}">{{ $product->category->name }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="card">
        <div class="card-body p-4">
            <div class="row g-4">
                {{-- Gallery: main image + thumbnails (Bootstrap carousel, no custom JS) --}}
                <div class="col-12 col-md-6">
                    @if ($product->images->isEmpty())
                        <div class="ratio ratio-1x1 rounded-3 overflow-hidden">
                            <div class="product-image-placeholder" aria-hidden="true"><i class="bi bi-image"></i></div>
                        </div>
                    @else
                        <div id="productGallery" class="carousel slide" data-bs-ride="false">
                            <div class="carousel-inner rounded-3 border">
                                @foreach ($product->images as $image)
                                    <div @class(['carousel-item', 'active' => $loop->first])>
                                        <div class="ratio ratio-1x1">
                                            <img src="{{ $image->url }}" alt="{{ $product->name }} – photo {{ $loop->iteration }}" class="gallery-image">
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            {{-- Thumbnails: Bootstrap marks the clicked one as active --}}
                            @if ($product->images->count() > 1)
                                <div class="carousel-indicators gallery-thumbs">
                                    @foreach ($product->images as $image)
                                        <button type="button" data-bs-target="#productGallery" data-bs-slide-to="{{ $loop->index }}"
                                                @class(['active' => $loop->first])
                                                aria-label="Show photo {{ $loop->iteration }}"
                                                @if ($loop->first) aria-current="true" @endif>
                                            <img src="{{ $image->url }}" alt="">
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Product info --}}
                <div class="col-12 col-md-6">
                    <p class="text-muted mb-1">{{ $product->category->name }}</p>
                    <h1 class="h3 fw-bold">{{ $product->name }}</h1>

                    <div class="d-flex align-items-center gap-3 my-3">
                        <span class="fs-3 fw-bold text-primary">{{ $product->formattedPrice() }}</span>
                        <x-stock-badge :product="$product" class="fs-6" />
                    </div>

                    @if ($product->description)
                        <p class="text-secondary">{{ $product->description }}</p>
                    @endif

                    <form method="POST" action="{{ route('cart.add') }}" data-ajax-cart class="mt-4">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="d-flex gap-2 align-items-end">
                            <div style="max-width: 110px;">
                                <label for="quantity" class="form-label small text-muted">Quantity</label>
                                <input id="quantity" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1"
                                       max="{{ max(1, min(99, $product->stock)) }}"
                                       class="form-control @error('quantity') is-invalid @enderror"
                                       @disabled(! $product->isInStock())>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg flex-grow-1" @disabled(! $product->isInStock())>
                                <i class="bi bi-cart-plus"></i>
                                {{ $product->isInStock() ? 'Add to cart' : 'Out of stock' }}
                            </button>
                        </div>

                        @error('quantity')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                        @error('product_id')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
