<x-admin-layout title="New promo code">
    <h1 class="h4 mb-4">New promo code</h1>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.promo-codes.store') }}">
                @csrf

                @include('admin.promo-codes._form', ['promoCode' => null])

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Create promo code</button>
                    <x-cancel-button :href="route('admin.promo-codes.index')" />
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
