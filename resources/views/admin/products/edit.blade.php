<x-admin-layout title="Edit product">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 mb-0">Edit product</h1>
        <x-stock-badge :product="$product" />
    </div>

    <div class="card mb-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.products._form', ['imageSlotsLeft' => max(0, $maxImages - $product->images->count())])

                <div class="form-actions mt-4">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Save changes</button>
                    <x-cancel-button :href="route('admin.products.index')" />
                </div>
            </form>
        </div>
    </div>

    {{-- Existing images. Each delete is its own form, because forms can't be nested. --}}
    <div class="card">
        <div class="card-body p-4">
            <h2 class="h6 mb-3">Current images ({{ $product->images->count() }}/{{ $maxImages }})</h2>

            @if ($product->images->isEmpty())
                <p class="text-muted small mb-0">No images yet.</p>
            @else
                <div class="row g-3">
                    @foreach ($product->images as $image)
                        <div class="col-6 col-md-3">
                            <div class="border rounded-3 p-2 text-center h-100">
                                <img src="{{ $image->url }}" alt="{{ $product->name }}" class="img-fluid rounded-2 mb-2 product-image-preview">
                                @if ($image->is_primary)
                                    <span class="badge text-bg-primary d-block mb-2">Main photo</span>
                                @endif
                                <form method="POST" action="{{ route('admin.product-images.destroy', $image) }}"
                                      onsubmit="return confirm('Remove this image?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
