{{-- Shared by create and edit. Expects $promoCode (may be null). --}}
<div class="row g-3">
    <div class="col-md-6">
        <label for="code" class="form-label">Code</label>
        <input id="code" type="text" name="code" value="{{ old('code', $promoCode?->code) }}"
               class="form-control text-uppercase @error('code') is-invalid @enderror"
               required maxlength="30" pattern="[A-Za-z0-9]+" autofocus>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Letters and numbers only. Saved in uppercase.</div>
    </div>

    <div class="col-md-3">
        <label for="type" class="form-label">Type</label>
        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
            @foreach (App\Enums\PromoType::cases() as $type)
                <option value="{{ $type->value }}" @selected(old('type', $promoCode?->type->value) === $type->value)>
                    {{ $type->label() }}
                </option>
            @endforeach
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="value" class="form-label">Value</label>
        <input id="value" type="number" name="value" value="{{ old('value', $promoCode?->value) }}"
               class="form-control @error('value') is-invalid @enderror" required min="0.01" step="0.01">
        @error('value')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">% (1–100) or $ amount.</div>
    </div>

    <div class="col-md-4">
        <label for="min_subtotal" class="form-label">Minimum order ($)</label>
        <input id="min_subtotal" type="number" name="min_subtotal" value="{{ old('min_subtotal', $promoCode?->min_subtotal) }}"
               class="form-control @error('min_subtotal') is-invalid @enderror" min="0" step="0.01">
        @error('min_subtotal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Leave empty for no minimum.</div>
    </div>

    <div class="col-md-4">
        <label for="max_uses" class="form-label">Max uses</label>
        <input id="max_uses" type="number" name="max_uses" value="{{ old('max_uses', $promoCode?->max_uses) }}"
               class="form-control @error('max_uses') is-invalid @enderror" min="1" step="1">
        @error('max_uses')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Leave empty for unlimited.</div>
    </div>

    <div class="col-md-4">
        <label for="expires_at" class="form-label">Expires at</label>
        <input id="expires_at" type="datetime-local" name="expires_at"
               value="{{ old('expires_at', $promoCode?->expires_at?->format('Y-m-d\TH:i')) }}"
               class="form-control @error('expires_at') is-invalid @enderror">
        @error('expires_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        <div class="form-text">Leave empty to never expire.</div>
    </div>

    <div class="col-12">
        <div class="form-check form-switch">
            <input id="is_active" type="checkbox" name="is_active" value="1" class="form-check-input"
                   @checked(old('is_active', $promoCode?->is_active ?? true))>
            <label for="is_active" class="form-check-label">Active</label>
        </div>
    </div>
</div>
