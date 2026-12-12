<x-app-layout>
    <x-slot:title>Shop</x-slot:title>

    <h1 class="visually-hidden">Shop</h1>

    {{-- Shop home: best sellers carousel. Search/category results (or no sales yet): the small banner --}}
    @if ($bestSellers->isNotEmpty())
        <x-best-sellers-carousel :products="$bestSellers" />
    @else
        <section class="shop-hero rounded-3 p-4 p-md-5 mb-4">
            <h2 class="h2 fw-bold mb-2">Tech accessories you'll actually use</h2>
            <p class="mb-0 text-white-50">Cases, chargers, audio and power banks, shipped fast from {{ config('app.name') }}.</p>
        </section>
    @endif

    {{-- Categories are picked in the sidebar (layouts/sidebar) --}}
    <section>
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                @foreach ($errors->all() as $message)
                    <div>{{ $message }}</div>
                @endforeach
            </div>
        @endif

        <form method="GET" action="{{ route('home') }}"
              class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            @if ($activeCategory !== '')
                <input type="hidden" name="category" value="{{ $activeCategory }}">
            @endif
            @if ($search !== '')
                <input type="hidden" name="q" value="{{ $search }}">
            @endif

            <p class="mb-0 text-muted">
                Showing <strong class="text-body">{{ $products->total() }}</strong>
                {{ Str::plural('product', $products->total()) }}
                @if ($search !== '')
                    for "<strong class="text-body">{{ $search }}</strong>"
                @endif
                @if ($activeCategoryName !== null)
                    in <strong class="text-body">{{ $activeCategoryName }}</strong>
                @endif
            </p>

            <div class="d-flex align-items-center gap-2">
                <label for="sort" class="small text-muted text-nowrap">Sort by</label>
                <select id="sort" name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach ($sortOptions as $value => $label)
                        <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <noscript><button type="submit" class="btn btn-sm btn-outline-primary">Apply</button></noscript>
            </div>
        </form>

        @if ($products->isEmpty())
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="bi bi-search fs-1 text-muted"></i>
                    <h2 class="h5 mt-3">No products found</h2>
                    <p class="text-muted">Try another search term or category.</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">Clear filters</a>
                </div>
            </div>
        @else
            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">
                @foreach ($products as $product)
                    <div class="col">
                        <x-product-card :product="$product" />
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </section>
</x-app-layout>
