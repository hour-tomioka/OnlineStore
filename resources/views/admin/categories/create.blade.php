<x-admin-layout title="New category">
    <h1 class="h4 mb-4">New category</h1>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf

                @include('admin.categories._form', ['category' => null])

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Create category</button>
                    <x-cancel-button :href="route('admin.categories.index')" />
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
