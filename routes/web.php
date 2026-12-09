<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Base\WelcomeBaseController;

Route::get('/', WelcomeBaseController::class)->name('base.welcome');
