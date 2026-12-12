<x-admin-layout title="Edit promo code">
    <h1 class="h4 mb-4">Edit promo code</h1>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.promo-codes.update', $promoCode) }}">
                @csrf
                @method('PUT')

                @include('admin.promo-codes._form')

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save changes</button>
                    <x-cancel-button :href="route('admin.promo-codes.index')" />
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
