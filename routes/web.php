<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BannerController;

// Admin panel routes
Route::prefix('admin')->group(function () {
    Route::resource('banners', BannerController::class);
});


// Public routes
Route::get('/', [BannerController::class, 'public'])->name('public.banners');
