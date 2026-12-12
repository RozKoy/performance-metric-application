<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Dashboard\ViewDashboardController;
use App\Http\Controllers\Web\Auth\Logout\ActionLogoutController;

Route::middleware('auth')->group(function () {
    Route::get('/', ViewDashboardController::class)->name('dashboard');
    Route::post('/logout', ActionLogoutController::class)->name('logout');
});
