<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\PromoType;
use App\Models\PromoCode;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StorePromoCodeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isPercent = $this->input('type') === PromoType::Percent->value;

        return [
            'code' => ['required', 'string', 'max:30', 'alpha_num:ascii', $this->uniqueCodeRule()],
            'type' => ['required', Rule::enum(PromoType::class)],
            // percent: 1–100, fixed: more than $0
            'value' => $isPercent
                ? ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:100']
                : ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999.99'],
            'min_subtotal' => ['nullable', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.alpha_num' => 'The code may only contain letters and numbers.',
            'value.min' => 'A percentage discount must be between 1 and 100.',
            'value.max' => $this->input('type') === PromoType::Percent->value
                ? 'A percentage discount must be between 1 and 100.'
                : 'The value is too large.',
            'value.gt' => 'A fixed discount must be more than $0.',
        ];
    }

    /**
     * Uppercase the code before checking it is unique (codes are stored in uppercase),
     * and turn an unticked "Active" checkbox into false.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => is_string($this->input('code')) ? PromoCode::normalize($this->input('code')) : $this->input('code'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    protected function uniqueCodeRule(): Unique
    {
        return Rule::unique(PromoCode::class, 'code');
    }
}
