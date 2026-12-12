@props(['href', 'label' => 'Cancel'])

{{-- A real (outlined) button for leaving a form without saving --}}
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-outline-secondary']) }}>
    <i class="bi bi-x-lg"></i> {{ $label }}
</a>
