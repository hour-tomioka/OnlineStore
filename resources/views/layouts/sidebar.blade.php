{{--
    Shop sidebar: shop links, categories, help/settings and the account block.
    Large screens: always visible on the left. Phones/tablets: a slide-out menu
    (Bootstrap "offcanvas-lg") opened from the top bar in layouts/app.
    The product search stays in the top bar (layouts/app).
    $cartCount and $sidebarCategories come from the View composer in AppServiceProvider.
--}}
@php
    $activeCategory = request()->routeIs('home') ? request()->string('category')->toString() : null;
@endphp

<aside class="offcanvas-lg offcanvas-start shop-sidebar" id="shopSidebar" tabindex="-1" aria-labelledby="shopSidebarLabel">
    <div class="offcanvas-header">
        <span class="shop-brand" id="shopSidebarLabel">
            <i class="bi bi-bag-heart-fill"></i> {{ config('app.name') }}
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#shopSidebar" aria-label="Close menu"></button>
    </div>

    <div class="offcanvas-body">
        <a href="{{ route('home') }}" class="shop-brand d-none d-lg-flex mb-4">
            <i class="bi bi-bag-heart-fill"></i> {{ config('app.name') }}
        </a>

        <p class="shop-sidebar-heading">Shop</p>
        <ul class="nav flex-column gap-1">
            <li class="nav-item">
                <a href="{{ route('home') }}" @class(['nav-link', 'active' => $activeCategory === ''])
                   @if ($activeCategory === '') aria-current="page" @endif>
                    <i class="bi bi-grid me-2"></i>All products
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('cart.index') }}" @class(['nav-link d-flex align-items-center', 'active' => request()->routeIs('cart.*', 'checkout.*')])>
                    <i class="bi bi-cart3 me-2"></i>Cart
                    {{-- Always rendered (hidden when 0) so cart.js can show it after an AJAX add --}}
                    <span @class(['badge rounded-pill bg-primary ms-auto', 'd-none' => $cartCount === 0]) data-cart-count>{{ $cartCount }}</span>
                </a>
            </li>
            @auth
                <li class="nav-item">
                    <a href="{{ route('orders.index') }}" @class(['nav-link', 'active' => request()->routeIs('orders.*')])>
                        <i class="bi bi-receipt me-2"></i>My orders
                    </a>
                </li>
                @if (auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link">
                            <i class="bi bi-speedometer2 me-2"></i>Admin
                        </a>
                    </li>
                @endif
            @endauth
        </ul>

        <p class="shop-sidebar-heading mt-4">Categories</p>
        <ul class="nav flex-column gap-1">
            @forelse ($sidebarCategories as $category)
                <li class="nav-item">
                    <a href="{{ route('home', ['category' => $category->slug]) }}"
                       @class(['nav-link d-flex align-items-center', 'active' => $activeCategory === $category->slug])
                       @if ($activeCategory === $category->slug) aria-current="page" @endif>
                        <i class="bi bi-{{ $category->icon() }} me-2"></i>{{ $category->name }}
                        <span class="sidebar-count ms-auto">{{ $category->products_count }}</span>
                    </a>
                </li>
            @empty
                <li class="nav-item"><span class="nav-link disabled">No categories yet</span></li>
            @endforelse
        </ul>

        <ul class="nav flex-column gap-1 mt-4">
            <li class="nav-item">
                <a href="{{ route('help') }}" @class(['nav-link', 'active' => request()->routeIs('help')])>
                    <i class="bi bi-question-circle me-2"></i>Help
                </a>
            </li>
            @auth
                <li class="nav-item">
                    <a href="{{ route('profile.edit') }}" @class(['nav-link', 'active' => request()->routeIs('profile.*')])>
                        <i class="bi bi-gear me-2"></i>Settings
                    </a>
                </li>
            @endauth
        </ul>

        {{-- Account, pinned to the bottom of the sidebar --}}
        <div class="shop-user mt-auto">
            @auth
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-2 mb-2 text-reset text-decoration-none">
                    <i class="bi bi-person-circle fs-4 text-muted"></i>
                    <div class="text-truncate">
                        <div class="fw-semibold text-truncate">{{ auth()->user()->name }}</div>
                        <div class="small text-muted text-truncate">Your account</div>
                    </div>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-right"></i> Sign out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100 mb-2">
                    <i class="bi bi-box-arrow-in-right"></i> Sign in
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-secondary btn-sm w-100">Create an account</a>
            @endauth
        </div>
    </div>
</aside>
