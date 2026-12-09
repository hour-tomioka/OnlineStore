@props(['product'])

{{-- Usage: <x-stock-badge :product="$product" /> --}}
@if (! $product->isInStock())
    <span {{ $attributes->class('badge badge-stock-out') }}>Out of stock</span>
@elseif ($product->isLowStock())
    <span {{ $attributes->class('badge badge-stock-low') }}>Only {{ $product->stock }} left</span>
@else
    <span {{ $attributes->class('badge badge-stock-in') }}>In stock</span>
@endif
