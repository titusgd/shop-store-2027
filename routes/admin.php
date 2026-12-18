<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ComingSoonController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LocaleController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Middleware\EnsureAdminIsActive;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('login.store');
    });

    Route::middleware(['auth:admin', EnsureAdminIsActive::class])->group(function () {
        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('categories/{category}/toggle-active', [CategoryController::class, 'toggleActive'])
            ->name('categories.toggle-active');

        Route::get('products', [ProductController::class, 'index'])->name('products.index');
        Route::get('products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('products', [ProductController::class, 'store'])->name('products.store');
        Route::get('products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        Route::post('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
            ->name('products.toggle-status');
        Route::post('products/{product}/skus/{sku}/adjust-stock', [ProductController::class, 'adjustStock'])
            ->name('products.skus.adjust-stock');

        Route::get('orders', ComingSoonController::class)->name('orders.index');

        Route::middleware(EnsureSuperAdmin::class)->group(function () {
            Route::get('shipping-zones', ComingSoonController::class)->name('shipping-zones.index');
            Route::get('currencies', ComingSoonController::class)->name('currencies.index');
            Route::get('payment-accounts', ComingSoonController::class)->name('payment-accounts.index');
            Route::get('settings', ComingSoonController::class)->name('settings.index');

            Route::get('admins', [AdminController::class, 'index'])->name('admins.index');
            Route::get('admins/create', [AdminController::class, 'create'])->name('admins.create');
            Route::post('admins', [AdminController::class, 'store'])->name('admins.store');
            Route::get('admins/{admin}/edit', [AdminController::class, 'edit'])->name('admins.edit');
            Route::put('admins/{admin}', [AdminController::class, 'update'])->name('admins.update');
            Route::post('admins/{admin}/toggle-active', [AdminController::class, 'toggleActive'])
                ->name('admins.toggle-active');

            Route::get('locales', [LocaleController::class, 'index'])->name('locales.index');
            Route::get('locales/create', [LocaleController::class, 'create'])->name('locales.create');
            Route::post('locales', [LocaleController::class, 'store'])->name('locales.store');
            Route::get('locales/{locale}/edit', [LocaleController::class, 'edit'])->name('locales.edit');
            Route::put('locales/{locale}', [LocaleController::class, 'update'])->name('locales.update');
            Route::post('locales/{locale}/toggle-active', [LocaleController::class, 'toggleActive'])
                ->name('locales.toggle-active');
        });
    });
});
