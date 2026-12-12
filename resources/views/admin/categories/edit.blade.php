<x-admin-layout title="Edit category">
    <h1 class="h4 mb-4">Edit category</h1>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')

                @include('admin.categories._form')

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save changes</button>
                    <x-cancel-button :href="route('admin.categories.index')" />
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
