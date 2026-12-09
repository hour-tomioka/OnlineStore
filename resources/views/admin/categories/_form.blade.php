{{-- Shared by create and edit. Expects $category (may be null). --}}
<div class="mb-3">
    <label for="name" class="form-label">Name</label>
    <input id="name" type="text" name="name" value="{{ old('name', $category?->name) }}"
           class="form-control @error('name') is-invalid @enderror"
           required maxlength="100" autofocus>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">The URL slug is generated from the name.</div>
</div>
