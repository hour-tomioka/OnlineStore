<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top site-navbar">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <i class="bi bi-bag-heart-fill text-primary"></i>
            {{ config('app.name') }}
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav"
                aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            {{-- Left side --}}
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('home', 'products.show')])
                       href="{{ route('home') }}">Shop</a>
                </li>

                @auth
                    @if (auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a @class(['nav-link', 'active' => request()->routeIs('admin.*')])
                               href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Admin
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>

            {{-- Product search: submits to the shop home as ?q= --}}
            <form method="GET" action="{{ route('home') }}" class="d-flex my-2 my-lg-0 me-lg-3 navbar-search" role="search">
                <div class="input-group input-group-sm search-pill">
                    <input type="search" name="q" value="{{ request()->routeIs('home') ? request('q') : '' }}"
                           class="form-control" placeholder="Search products" aria-label="Search products">
                    <button type="submit" class="btn btn-primary" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            {{-- Right side --}}
            <ul class="navbar-nav ms-auto align-items-lg-center">
                {{-- Cart: $cartCount comes from the View composer in AppServiceProvider --}}
                <li class="nav-item me-lg-2">
                    <a @class(['nav-link position-relative', 'active' => request()->routeIs('cart.*')])
                       href="{{ route('cart.index') }}" aria-label="Cart, {{ $cartCount }} {{ Str::plural('item', $cartCount) }}">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span class="d-lg-none ms-1">Cart</span>
                        {{-- Always rendered (hidden when 0) so cart.js can show it after an AJAX add --}}
                        <span @class(['badge rounded-pill bg-primary cart-badge', 'd-none' => $cartCount === 0]) data-cart-count>{{ $cartCount }}</span>
                    </a>
                </li>

                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">My account</a></li>
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}">My orders</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right"></i> Log out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Log in</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>