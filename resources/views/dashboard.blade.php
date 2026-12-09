<x-app-layout>
    <x-slot:title>My account</x-slot:title>

    <x-slot name="header">
        <h1 class="h4 mb-0"><i class="bi bi-person-circle"></i> My account</h1>
    </x-slot>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h2 class="h5">Welcome back, {{ auth()->user()->name }}!</h2>
            <p class="text-muted mb-3">You are logged in as {{ auth()->user()->email }}.</p>

            <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-pencil"></i> Edit profile
            </a>
        </div>
    </div>
</x-app-layout>
