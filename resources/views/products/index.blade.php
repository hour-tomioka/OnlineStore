<x-app-layout>
    <x-slot:title>Shop</x-slot:title>

    {{-- Small dark hero banner --}}
    <section class="shop-hero rounded-3 p-4 p-md-5 mb-4">
        <h1 class="h2 fw-bold mb-2">Tech accessories you'll actually use</h1>
        <p class="mb-0 text-white-50">Cases, chargers, audio and power banks, shipped fast from {{ config('app.name') }}.</p>
    </section>

    <div class="row g-4">
        {{-- Left: categories --}}
        <aside class="col-12 col-lg-3">
            <div class="card">
                <div class="card-body p-2">
                    <p class="text-uppercase text-muted small fw-semibold px-2 pt-1 mb-2">Categories</p>
                    <div class="list-group list-group-flush category-list">
                        <a href="{{ route('home', array_filter(['q' => $search, 'sort' => $sort === 'newest' ? null : $sort])) }}"
                           @class(['list-group-item list-group-item-action d-flex justify-content-between align-items-center', 'active' => $activeCategory === ''])
                           @if ($activeCategory === '') aria-current="true" @endif>
                            All products
                            <span class="badge rounded-pill text-bg-light">{{ $categories->sum('products_count') }}</span>
                        </a>
                        @foreach ($categories as $category)
                            <a href="{{ route('home', array_filter(['category' => $category->slug, 'q' => $search, 'sort' => $sort === 'newest' ? null : $sort])) }}"
                               @class(['list-group-item list-group-item-action d-flex justify-content-between align-items-center', 'active' => $activeCategory === $category->slug])
                               @if ($activeCategory === $category->slug) aria-current="true" @endif>
                                {{ $category->name }}
                                <span class="badge rounded-pill text-bg-light">{{ $category->products_count }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>

        {{-- Right: results --}}
        <section class="col-12 col-lg-9">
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
                <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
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
    </div>
</x-app-layout>
