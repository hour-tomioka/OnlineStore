<?php

declare(strict_types=1);

namespace App\Providers;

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

        // Every page that shows the navbar gets $cartCount for the cart badge.
        View::composer('layouts.navigation', function (ViewInstance $view): void {
            $view->with('cartCount', app(CartService::class)->count());
        });
    }
}
