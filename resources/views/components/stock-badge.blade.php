@props(['stock'])

@if ($stock <= 0)
    <span {{ $attributes->class('badge badge-stock-out') }}>Out of stock</span>
@elseif ($stock <= \App\Models\Product::LOW_STOCK_THRESHOLD)
    <span {{ $attributes->class('badge badge-stock-low') }}>Only {{ $stock }} left</span>
@else
    <span {{ $attributes->class('badge badge-stock-in') }}>In stock</span>
@endif
