<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Every shop page gets $cartCount for the cart badges and $sidebarCategories
        // for the sidebar (layouts.sidebar is @included by layouts.app, so it sees both).
        View::composer('layouts.app', function (ViewInstance $view): void {
            $view->with([
                'cartCount' => app(CartService::class)->count(),
                'sidebarCategories' => Category::query()->withCount('products')->orderBy('name')->get(),
            ]);
        });
    }
}
