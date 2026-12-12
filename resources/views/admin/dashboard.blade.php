<x-admin-layout title="Admin dashboard">
    <h1 class="h4 mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h1>

    @php
        $cards = [
            ['label' => 'Orders', 'value' => $orderCount, 'icon' => 'receipt', 'color' => 'text-primary', 'route' => 'admin.orders.index'],
            ['label' => 'Revenue', 'value' => '$'.number_format($revenue, 2), 'icon' => 'cash-stack', 'color' => 'text-success', 'route' => null],
            ['label' => 'Products', 'value' => $productCount, 'icon' => 'box-seam', 'color' => 'text-primary', 'route' => 'admin.products.index'],
            ['label' => 'Categories', 'value' => $categoryCount, 'icon' => 'tags', 'color' => 'text-primary', 'route' => 'admin.categories.index'],
            ['label' => 'Low stock', 'value' => $lowStockCount, 'icon' => 'exclamation-triangle', 'color' => 'text-warning', 'route' => null],
            ['label' => 'Out of stock', 'value' => $outOfStockCount, 'icon' => 'x-circle', 'color' => 'text-danger', 'route' => null],
            ['label' => 'Customers', 'value' => $customerCount, 'icon' => 'people', 'color' => 'text-primary', 'route' => null],
        ];
    @endphp

    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
        @foreach ($cards as $card)
            <div class="col">
                <div class="card stat-card h-100">
                    <div class="card-body">
                        <p class="text-muted small mb-1">
                            <i class="bi bi-{{ $card['icon'] }} {{ $card['color'] }}"></i> {{ $card['label'] }}
                        </p>
                        <p class="stat-value mb-0">{{ $card['value'] }}</p>
                        @if ($card['route'])
                            <a href="{{ route($card['route']) }}" class="stretched-link small">Manage</a>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Charts: filled in by resources/js/admin-dashboard.js from the JSON at data-url --}}
    <div class="row g-3 mt-1" id="sales-report" data-url="{{ route('admin.reports.sales') }}">
        <div class="col-12 col-xl-7">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3">Revenue (last 30 days)</h2>
                    <div class="chart-box">
                        <canvas id="revenue-chart" role="img" aria-label="Line chart of revenue per day for the last 30 days"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-5">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 mb-3">Top 5 products by units sold</h2>
                    <div class="chart-box">
                        <canvas id="top-products-chart" role="img" aria-label="Bar chart of the 5 best-selling products"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Shown while loading; replaced by an error message if the request fails --}}
        <div class="col-12" data-report-status>
            <div class="text-muted small d-flex align-items-center gap-2">
                <span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Loading sales report…
            </div>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/admin-dashboard.js')
    @endpush
</x-admin-layout>
