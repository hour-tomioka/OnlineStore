<x-admin-layout title="Admin dashboard">
    <h1 class="h4 mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h1>

    @php
        $cards = [
            ['label' => 'Products', 'value' => $productCount, 'icon' => 'box-seam', 'color' => 'text-primary', 'route' => 'admin.products.index'],
            ['label' => 'Categories', 'value' => $categoryCount, 'icon' => 'tags', 'color' => 'text-primary', 'route' => 'admin.categories.index'],
            ['label' => 'Low stock', 'value' => $lowStockCount, 'icon' => 'exclamation-triangle', 'color' => 'text-warning', 'route' => null],
            ['label' => 'Out of stock', 'value' => $outOfStockCount, 'icon' => 'x-circle', 'color' => 'text-danger', 'route' => null],
            ['label' => 'Customers', 'value' => $customerCount, 'icon' => 'people', 'color' => 'text-primary', 'route' => null],
        ];
    @endphp

    <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-5 g-3">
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
</x-admin-layout>
