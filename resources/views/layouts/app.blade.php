<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@isset($title){{ $title }} · @endisset{{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts') {{-- page-only scripts, e.g. the admin dashboard charts --}}
</head>
<body class="bg-light">
    <div class="shop-shell">
        @include('layouts.sidebar')

        <div class="shop-main">
            {{-- Top bar on every page: product search and cart (+ menu button and logo on phones) --}}
            <header class="shop-topbar">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#shopSidebar" aria-controls="shopSidebar" aria-label="Open menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <a href="{{ route('home') }}" class="shop-brand d-none d-sm-flex d-lg-none">
                    <i class="bi bi-bag-heart-fill"></i> {{ config('app.name') }}
                </a>

                {{-- Product search: submits to the shop home as ?q= --}}
                <form method="GET" action="{{ route('home') }}" class="shop-search" role="search">
                    <div class="input-group search-pill">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request()->routeIs('home') ? request('q') : '' }}"
                               class="form-control" placeholder="Search products" aria-label="Search products">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>
                </form>

                <a href="{{ route('cart.index') }}" class="btn btn-link text-reset position-relative px-2 ms-auto"
                   aria-label="Cart, {{ $cartCount }} {{ Str::plural('item', $cartCount) }}">
                    <i class="bi bi-cart3 fs-4"></i>
                    <span @class(['badge rounded-pill bg-primary cart-badge', 'd-none' => $cartCount === 0]) data-cart-count>{{ $cartCount }}</span>
                </a>
            </header>

            @isset($header)
                <header class="bg-white border-bottom">
                    <div class="container-xl py-3 px-3 px-lg-5">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="container-xl py-4 px-3 px-lg-5 flex-grow-1">
                <x-flash-message />

                {{ $slot }}
            </main>

            @include('layouts.footer')
        </div>
    </div>

    {{-- Toasts from resources/js/cart.js appear here; aria-live makes screen readers announce them --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container" aria-live="polite" aria-atomic="true"></div>
</body>
</html>
