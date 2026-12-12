<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Revenue counts every order except cancelled ones (same rule as the sales chart).
     */
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'lowStockCount' => Product::lowStock()->count(),
            'outOfStockCount' => Product::outOfStock()->count(),
            'customerCount' => User::where('role', UserRole::Customer->value)->count(),
            'orderCount' => Order::count(),
            'revenue' => (float) Order::where('status', '!=', OrderStatus::Cancelled)->sum('total'),
        ]);
    }
}
