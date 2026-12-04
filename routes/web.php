<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::inertia('admin', 'dashboard')->name('admin.dashboard');
});

require __DIR__.'/settings.php';
require __DIR__.'/order.php';
