<x-app-layout>
    <x-slot:title>Admin</x-slot:title>

    <x-slot name="header">
        <h1 class="h4 mb-0"><i class="bi bi-speedometer2"></i> Admin dashboard</h1>
    </x-slot>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted small mb-1">Customers</p>
                    <p class="stat-value mb-0">{{ $customerCount }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>