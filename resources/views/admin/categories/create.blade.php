<x-admin-layout title="New category">
    <h1 class="h4 mb-4">New category</h1>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf

                @include('admin.categories._form', ['category' => null])

                <button type="submit" class="btn btn-primary">Create category</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</x-admin-layout>
