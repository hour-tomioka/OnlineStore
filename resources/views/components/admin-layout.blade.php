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

<x-app-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="row g-4">
        {{-- Left sidebar --}}
        <aside class="col-12 col-lg-3 col-xl-2">
            <nav class="card admin-sidebar p-2">
                <p class="text-uppercase text-muted small fw-semibold px-2 pt-1 mb-2">Admin</p>
                <ul class="nav flex-column gap-1">
                    @foreach ($links as $link)
                        <li class="nav-item">
                            @if (Route::has($link['route']))
                                <a href="{{ route($link['route']) }}"
                                   @class(['nav-link', 'active' => request()->routeIs($link['active'])])>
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
            </nav>
        </aside>

        {{-- Page content --}}
        <div class="col-12 col-lg-9 col-xl-10">
            {{ $slot }}
        </div>
    </div>
</x-app-layout>
