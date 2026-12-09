{{-- Shared by create and edit. Expects $product (may be null), $categories and $imageSlotsLeft. --}}
<div class="row g-3">
    <div class="col-12 col-md-8">
        <label for="name" class="form-label">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product?->name) }}"
               class="form-control @error('name') is-invalid @enderror" required maxlength="150">
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="category_id" class="form-label">Category</label>
        <select id="category_id" name="category_id"
                class="form-select @error('category_id') is-invalid @enderror" required>
            <option value="">Choose…</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description <span class="text-muted small">(optional)</span></label>
        <textarea id="description" name="description" rows="3"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $product?->description) }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-6 col-md-4">
        <label for="price" class="form-label">Price ($)</label>
        <input id="price" type="number" name="price" step="0.01" min="0"
               value="{{ old('price', $product?->price) }}"
               class="form-control @error('price') is-invalid @enderror" required>
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-6 col-md-4">
        <label for="stock" class="form-label">Stock</label>
        <input id="stock" type="number" name="stock" step="1" min="0"
               value="{{ old('stock', $product?->stock ?? 0) }}"
               class="form-control @error('stock') is-invalid @enderror" required>
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="images" class="form-label">
            Images <span class="text-muted small">(JPG, PNG or WEBP, max 2 MB each, {{ $imageSlotsLeft }} more allowed)</span>
        </label>
        @php($imageErrors = collect($errors->get('images'))->merge(collect($errors->get('images.*'))->flatten()))
        <input id="images" type="file" name="images[]" multiple accept=".jpg,.jpeg,.png,.webp"
               @disabled($imageSlotsLeft === 0)
               @class(['form-control', 'is-invalid' => $imageErrors->isNotEmpty()])>
        @foreach ($imageErrors->unique() as $message)
            <div class="invalid-feedback">{{ $message }}</div>
        @endforeach
        @if ($imageSlotsLeft === 0)
            <div class="form-text">This product already has the maximum number of images. Remove one to upload another.</div>
        @else
            <div class="form-text">The first image becomes the main photo if the product has none yet.</div>
        @endif
    </div>
</div>
