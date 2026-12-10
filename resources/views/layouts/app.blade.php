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
<body class="bg-light d-flex flex-column min-vh-100">
    @include('layouts.navigation')

    @isset($header)
        <header class="bg-white border-bottom">
            <div class="container py-3">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="container py-4 flex-grow-1">
        <x-flash-message />

        {{ $slot }}
    </main>

    {{-- Toasts from resources/js/cart.js appear here; aria-live makes screen readers announce them --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container" aria-live="polite" aria-atomic="true"></div>

    <footer class="bg-white border-top py-3 mt-auto">
        <div class="container text-center small text-muted">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </div>
    </footer>
</body>
</html>