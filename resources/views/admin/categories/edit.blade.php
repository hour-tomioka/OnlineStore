<x-admin-layout title="Edit category">
    <h1 class="h4 mb-4">Edit category</h1>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')

                @include('admin.categories._form')

                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</x-admin-layout>
