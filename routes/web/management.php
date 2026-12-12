<?php

use App\Support\Permissions;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Management\Roles\ViewRoleEditController;
use App\Http\Controllers\Web\Management\Users\ViewUserEditController;
use App\Http\Controllers\Web\Management\Roles\ViewRoleIndexController;
use App\Http\Controllers\Web\Management\Users\ViewUserIndexController;
use App\Http\Controllers\Web\Management\Roles\ViewRoleCreateController;
use App\Http\Controllers\Web\Management\Users\ViewUserCreateController;
use App\Http\Controllers\Web\Management\Roles\ActionRoleStoreController;
use App\Http\Controllers\Web\Management\Users\ActionUserStoreController;
use App\Http\Controllers\Web\Management\Roles\ActionRoleUpdateController;
use App\Http\Controllers\Web\Management\Users\ActionUserUnlockController;
use App\Http\Controllers\Web\Management\Users\ActionUserUpdateController;
use App\Http\Controllers\Web\Management\Roles\ActionRoleDestroyController;
use App\Http\Controllers\Web\Management\Users\ActionUserDestroyController;
use App\Http\Controllers\Web\Management\Users\ActionUserToggleStatusController;

Route::middleware('auth')->prefix('management')->name('management.')->group(function () {
    Route::get('/roles', ViewRoleIndexController::class)->middleware('can:' . Permissions::ROLES_VIEW)->name('roles.index');
    Route::get('/roles/create', ViewRoleCreateController::class)->middleware('can:' . Permissions::ROLES_CREATE)->name('roles.create');
    Route::post('/roles', ActionRoleStoreController::class)->middleware('can:' . Permissions::ROLES_CREATE)->name('roles.store');
    Route::get('/roles/{role}/edit', ViewRoleEditController::class)->middleware('can:' . Permissions::ROLES_UPDATE)->name('roles.edit');
    Route::put('/roles/{role}', ActionRoleUpdateController::class)->middleware('can:' . Permissions::ROLES_UPDATE)->name('roles.update');
    Route::delete('/roles/{role}', ActionRoleDestroyController::class)->middleware('can:' . Permissions::ROLES_DELETE)->name('roles.destroy');

    Route::get('/users', ViewUserIndexController::class)->middleware('can:' . Permissions::USERS_VIEW)->name('users.index');
    Route::get('/users/create', ViewUserCreateController::class)->middleware('can:' . Permissions::USERS_CREATE)->name('users.create');
    Route::post('/users', ActionUserStoreController::class)->middleware('can:' . Permissions::USERS_CREATE)->name('users.store');
    Route::get('/users/{user}/edit', ViewUserEditController::class)->middleware('can:' . Permissions::USERS_UPDATE)->name('users.edit');
    Route::put('/users/{user}', ActionUserUpdateController::class)->middleware('can:' . Permissions::USERS_UPDATE)->name('users.update');
    Route::delete('/users/{user}', ActionUserDestroyController::class)->middleware('can:' . Permissions::USERS_DELETE)->name('users.destroy');
    Route::post('/users/{user}/unlock', ActionUserUnlockController::class)->middleware('can:' . Permissions::USERS_UNLOCK)->name('users.unlock');
    Route::post('/users/{user}/status', ActionUserToggleStatusController::class)->middleware('can:' . Permissions::USERS_UPDATE)->name('users.status');
});
