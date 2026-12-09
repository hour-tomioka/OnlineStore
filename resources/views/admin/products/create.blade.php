<x-admin-layout title="New product">
    <h1 class="h4 mb-4">New product</h1>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf

                @include('admin.products._form', ['product' => null, 'imageSlotsLeft' => \App\Http\Requests\Admin\StoreProductRequest::MAX_IMAGES])

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Create product</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-link">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
