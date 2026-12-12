<?php

declare(strict_types=1);

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\PromoCodeController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CartPromoController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
| Public shop: no login needed.
*/
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::view('/help', 'help')->name('help');

/*
| Session cart: guests can use it too.
*/
Route::controller(CartController::class)->prefix('cart')->name('cart.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/items', 'add')->name('add');
    Route::patch('/items/{product}', 'update')->name('update');
    Route::delete('/items/{product}', 'remove')->name('remove');

    Route::post('/promo', [CartPromoController::class, 'store'])->name('promo.apply');
    Route::delete('/promo', [CartPromoController::class, 'destroy'])->name('promo.remove');
});

Route::get('/dashboard', AccountController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    | Checkout and order history: guests are sent to /login and brought back afterwards.
    */
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
});

/*
| Admin area: 'auth' sends guests to /login, 'admin' gives customers a 403.
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('reports/sales', SalesReportController::class)->name('reports.sales');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('products', AdminProductController::class)->except('show');
        Route::resource('promo-codes', PromoCodeController::class)->except('show');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.update-status');

        Route::delete('product-images/{productImage}', [ProductImageController::class, 'destroy'])
            ->name('product-images.destroy');
    });

require __DIR__.'/auth.php';
