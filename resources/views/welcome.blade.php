<x-app-layout>
    <x-slot:title>Home</x-slot:title>

    <div class="p-4 p-md-5 bg-white rounded-3 shadow-sm">
        <h1 class="display-6 fw-bold">Welcome to {{ config('app.name') }}</h1>
        <p class="fs-5 text-muted col-lg-8">
            Browse our products, add them to your cart and check out in a few clicks.
        </p>

        @guest
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">Create account</a>
            <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">Log in</a>
        @endguest
    </div>
</x-app-layout>