<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rules\Unique;

/**
 * Same rules as creating a code, but the code being edited may keep its own name.
 */
class UpdatePromoCodeRequest extends StorePromoCodeRequest
{
    protected function uniqueCodeRule(): Unique
    {
        return parent::uniqueCodeRule()->ignore($this->route('promo_code'));
    }
}
