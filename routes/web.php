<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Base\WelcomeBaseController;
use App\Http\Controllers\Web\Locale\ActionLocaleController;
use App\Http\Controllers\Web\Auth\Login\ViewLoginController;
use App\Http\Controllers\Web\Auth\Login\ActionLoginController;
use App\Http\Controllers\Web\Dashboard\ViewDashboardController;
use App\Http\Controllers\Web\Auth\Logout\ActionLogoutController;
use App\Http\Controllers\Web\Auth\ResetPassword\ViewResetPasswordController;
use App\Http\Controllers\Web\Auth\ForgotPassword\ViewForgotPasswordController;
use App\Http\Controllers\Web\Auth\ResetPassword\ActionResetPasswordController;
use App\Http\Controllers\Web\Auth\ForgotPassword\ActionForgotPasswordController;

Route::post('/locale', ActionLocaleController::class)->name('locale.update');

Route::middleware('guest')->group(function () {
    Route::get('/login', ViewLoginController::class)->name('login');
    Route::post('/login', ActionLoginController::class)->middleware('throttle:login');

    Route::get('/forgot-password', ViewForgotPasswordController::class)->name('password.request');
    Route::post('/forgot-password', ActionForgotPasswordController::class)->middleware('throttle:forgot-password')->name('password.email');

    Route::get('/reset-password/{token}', ViewResetPasswordController::class)->name('password.reset');
    Route::post('/reset-password', ActionResetPasswordController::class)->middleware('throttle:reset-password')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/', ViewDashboardController::class)->name('dashboard');
    Route::post('/logout', ActionLogoutController::class)->name('logout');
});

Route::get('/welcome', WelcomeBaseController::class)->name('base.welcome');
