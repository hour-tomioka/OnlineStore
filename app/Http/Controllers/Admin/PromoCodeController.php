<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePromoCodeRequest;
use App\Http\Requests\Admin\UpdatePromoCodeRequest;
use App\Models\PromoCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PromoCodeController extends Controller
{
    public function index(): View
    {
        return view('admin.promo-codes.index', [
            'promoCodes' => PromoCode::query()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.promo-codes.create');
    }

    public function store(StorePromoCodeRequest $request): RedirectResponse
    {
        $promoCode = PromoCode::create($request->validated());

        return redirect()->route('admin.promo-codes.index')
            ->with('success', "Promo code {$promoCode->code} created.");
    }

    public function edit(PromoCode $promoCode): View
    {
        return view('admin.promo-codes.edit', ['promoCode' => $promoCode]);
    }

    public function update(UpdatePromoCodeRequest $request, PromoCode $promoCode): RedirectResponse
    {
        $promoCode->update($request->validated());

        return redirect()->route('admin.promo-codes.index')
            ->with('success', "Promo code {$promoCode->code} updated.");
    }

    /**
     * Orders that used this code keep their discount; their promo_code_id becomes null.
     */
    public function destroy(PromoCode $promoCode): RedirectResponse
    {
        $promoCode->delete();

        return redirect()->route('admin.promo-codes.index')
            ->with('success', "Promo code {$promoCode->code} deleted.");
    }
}
