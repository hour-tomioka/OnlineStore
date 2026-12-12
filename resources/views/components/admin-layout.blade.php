@props(['title'])

@php
    $links = [
        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard'],
        ['route' => 'admin.products.index', 'active' => 'admin.products.*', 'icon' => 'box-seam', 'label' => 'Products'],
        ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'icon' => 'tags', 'label' => 'Categories'],
        ['route' => 'admin.promo-codes.index', 'active' => 'admin.promo-codes.*', 'icon' => 'ticket-perforated', 'label' => 'Promo codes'],
        ['route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'icon' => 'receipt', 'label' => 'Orders'],
    ];
@endphp

{{--
    Admin pages have their own layout: no top navbar, a full-height sidebar instead.
    On phones the sidebar becomes a slide-out menu (Bootstrap "offcanvas-lg").
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} · Admin · {{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts') {{-- page-only scripts, e.g. the dashboard charts --}}
</head>
<body class="admin-body">
    {{-- Phones/tablets: a slim top bar with the menu button --}}
    <header class="admin-topbar d-lg-none">
        <a href="{{ route('admin.dashboard') }}" class="admin-brand">
            <i class="bi bi-bag-heart-fill"></i> {{ config('app.name') }} <span class="admin-brand-tag">Admin</span>
        </a>
        <button class="btn btn-outline-secondary btn-sm" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open menu">
            <i class="bi bi-list fs-5"></i>
        </button>
    </header>

    <div class="admin-shell">
        <aside class="offcanvas-lg offcanvas-start admin-sidebar" id="adminSidebar" tabindex="-1" aria-labelledby="adminSidebarLabel">
            <div class="offcanvas-header">
                <span class="admin-brand" id="adminSidebarLabel">
                    <i class="bi bi-bag-heart-fill"></i> {{ config('app.name') }} <span class="admin-brand-tag">Admin</span>
                </span>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close menu"></button>
            </div>

            <div class="offcanvas-body">
                <a href="{{ route('admin.dashboard') }}" class="admin-brand d-none d-lg-flex mb-4">
                    <i class="bi bi-bag-heart-fill"></i> {{ config('app.name') }} <span class="admin-brand-tag">Admin</span>
                </a>

                <p class="admin-sidebar-heading">Manage</p>
                <ul class="nav flex-column gap-1">
                    @foreach ($links as $link)
                        <li class="nav-item">
                            @if (Route::has($link['route']))
                                <a href="{{ route($link['route']) }}"
                                   @class(['nav-link', 'active' => request()->routeIs($link['active'])])
                                   @if (request()->routeIs($link['active'])) aria-current="page" @endif>
                                    <i class="bi bi-{{ $link['icon'] }} me-2"></i>{{ $link['label'] }}
                                </a>
                            @else
                                <span class="nav-link disabled" title="Coming soon">
                                    <i class="bi bi-{{ $link['icon'] }} me-2"></i>{{ $link['label'] }}
                                    <span class="badge text-bg-light ms-1">soon</span>
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <p class="admin-sidebar-heading mt-4">Store</p>
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link">
                            <i class="bi bi-shop me-2"></i>View shop
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}" class="nav-link">
                            <i class="bi bi-person-gear me-2"></i>Profile
                        </a>
                    </li>
                </ul>

                {{-- Signed-in admin, pinned to the bottom of the sidebar --}}
                <div class="admin-user mt-auto">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-person-circle fs-4 text-muted"></i>
                        <div class="text-truncate">
                            <div class="fw-semibold text-truncate">{{ auth()->user()->name }}</div>
                            <div class="small text-muted text-truncate">{{ auth()->user()->email }}</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="bi bi-box-arrow-right"></i> Log out
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="admin-main">
            <main class="admin-content">
                <x-flash-message />

                {{ $slot }}
            </main>

            <footer class="admin-footer">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }} · Admin area</span>
                <a href="{{ route('home') }}">Back to the shop <i class="bi bi-arrow-right"></i></a>
            </footer>
        </div>
    </div>

    {{-- Toasts from resources/js/cart.js --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container" aria-live="polite" aria-atomic="true"></div>
</body>
</html>
