<?php

use App\Modules\Catalog\Http\Controllers\Admin\CategoryController;
use App\Modules\Catalog\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');

    // TODO(1.3): tambahkan Gate/Policy permission katalog (AD-5).
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show', 'destroy']);
        Route::patch('categories/{category}/deactivate', [CategoryController::class, 'deactivate'])
            ->name('categories.deactivate');

        Route::resource('products', ProductController::class)->except(['show', 'destroy']);
        Route::patch('products/{product}/deactivate', [ProductController::class, 'deactivate'])
            ->name('products.deactivate');
    });
});

require __DIR__.'/settings.php';
