<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Base\WelcomeBaseController;
use App\Http\Controllers\Web\Locale\ActionLocaleController;

Route::post('/locale', ActionLocaleController::class)->name('locale.update');

require __DIR__ . '/web/auth.php';
require __DIR__ . '/web/dashboard.php';
require __DIR__ . '/web/management.php';

Route::get('/welcome', WelcomeBaseController::class)->name('base.welcome');
