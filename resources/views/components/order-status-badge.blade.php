@props(['status'])

{{-- Usage: <x-order-status-badge :status="$order->status" /> (colour comes from OrderStatus::color()) --}}
<span {{ $attributes->class(['badge', 'text-bg-'.$status->color()]) }}>{{ $status->label() }}</span>
