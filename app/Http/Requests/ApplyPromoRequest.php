<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Checks the shape of the code. Whether the code exists and can be used
 * for this cart is checked in CartService::applyPromo().
 */
class ApplyPromoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // guests may use the cart
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Please enter a promo code.',
        ];
    }
}
