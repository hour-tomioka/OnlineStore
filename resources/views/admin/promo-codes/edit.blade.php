<x-admin-layout title="Edit promo code">
    <h1 class="h4 mb-4">Edit promo code</h1>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.promo-codes.update', $promoCode) }}">
                @csrf
                @method('PUT')

                @include('admin.promo-codes._form')

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save changes</button>
                    <a href="{{ route('admin.promo-codes.index') }}" class="btn btn-link">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
