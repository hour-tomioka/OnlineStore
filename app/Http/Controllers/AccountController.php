<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The "My account" page (route name 'dashboard', where Breeze sends users after login).
 */
class AccountController extends Controller
{
    public const int LATEST_ORDERS = 3;

    public function __invoke(Request $request): View
    {
        return view('dashboard', [
            'latestOrders' => $request->user()->orders()
                ->latest()
                ->orderByDesc('id')
                ->limit(self::LATEST_ORDERS)
                ->get(),
        ]);
    }
}
