<?php

use App\Support\Permissions;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Management\Roles\ViewRoleEditController;
use App\Http\Controllers\Web\Management\Units\ViewUnitEditController;
use App\Http\Controllers\Web\Management\Users\ViewUserEditController;
use App\Http\Controllers\Web\Management\Roles\ViewRoleIndexController;
use App\Http\Controllers\Web\Management\Units\ViewUnitIndexController;
use App\Http\Controllers\Web\Management\Users\ViewUserIndexController;
use App\Http\Controllers\Web\Management\Roles\ViewRoleCreateController;
use App\Http\Controllers\Web\Management\Units\ViewUnitCreateController;
use App\Http\Controllers\Web\Management\Users\ViewUserCreateController;
use App\Http\Controllers\Web\Management\Roles\ActionRoleStoreController;
use App\Http\Controllers\Web\Management\Units\ActionUnitStoreController;
use App\Http\Controllers\Web\Management\Users\ActionUserStoreController;
use App\Http\Controllers\Web\Management\Roles\ActionRoleUpdateController;
use App\Http\Controllers\Web\Management\Units\ActionUnitUpdateController;
use App\Http\Controllers\Web\Management\Users\ActionUserUnlockController;
use App\Http\Controllers\Web\Management\Users\ActionUserUpdateController;
use App\Http\Controllers\Web\Management\Roles\ActionRoleDestroyController;
use App\Http\Controllers\Web\Management\Units\ActionUnitDestroyController;
use App\Http\Controllers\Web\Management\Users\ActionUserDestroyController;
use App\Http\Controllers\Web\Management\UnitLevels\ViewUnitLevelEditController;
use App\Http\Controllers\Web\Management\Users\ActionUserToggleStatusController;
use App\Http\Controllers\Web\Management\UnitLevels\ViewUnitLevelIndexController;
use App\Http\Controllers\Web\Management\UnitLevels\ViewUnitLevelCreateController;
use App\Http\Controllers\Web\Management\UnitLevels\ActionUnitLevelStoreController;
use App\Http\Controllers\Web\Management\UnitLevels\ActionUnitLevelUpdateController;
use App\Http\Controllers\Web\Management\UnitLevels\ActionUnitLevelDestroyController;

Route::middleware('auth')->prefix('management')->name('management.')->group(function () {
    Route::get('/units', ViewUnitIndexController::class)->middleware('can:' . Permissions::UNITS_VIEW)->name('units.index');
    Route::get('/units/create', ViewUnitCreateController::class)->middleware('can:' . Permissions::UNITS_CREATE)->name('units.create');
    Route::post('/units', ActionUnitStoreController::class)->middleware('can:' . Permissions::UNITS_CREATE)->name('units.store');
    Route::get('/units/{unit}/edit', ViewUnitEditController::class)->middleware('can:' . Permissions::UNITS_UPDATE)->name('units.edit');
    Route::put('/units/{unit}', ActionUnitUpdateController::class)->middleware('can:' . Permissions::UNITS_UPDATE)->name('units.update');
    Route::delete('/units/{unit}', ActionUnitDestroyController::class)->middleware('can:' . Permissions::UNITS_DELETE)->name('units.destroy');

    Route::get('/unit-levels', ViewUnitLevelIndexController::class)->middleware('can:' . Permissions::UNIT_LEVELS_VIEW)->name('unit-levels.index');
    Route::get('/unit-levels/create', ViewUnitLevelCreateController::class)->middleware('can:' . Permissions::UNIT_LEVELS_CREATE)->name('unit-levels.create');
    Route::post('/unit-levels', ActionUnitLevelStoreController::class)->middleware('can:' . Permissions::UNIT_LEVELS_CREATE)->name('unit-levels.store');
    Route::get('/unit-levels/{unitLevel}/edit', ViewUnitLevelEditController::class)->middleware('can:' . Permissions::UNIT_LEVELS_UPDATE)->name('unit-levels.edit');
    Route::put('/unit-levels/{unitLevel}', ActionUnitLevelUpdateController::class)->middleware('can:' . Permissions::UNIT_LEVELS_UPDATE)->name('unit-levels.update');
    Route::delete('/unit-levels/{unitLevel}', ActionUnitLevelDestroyController::class)->middleware('can:' . Permissions::UNIT_LEVELS_DELETE)->name('unit-levels.destroy');

    Route::get('/users', ViewUserIndexController::class)->middleware('can:' . Permissions::USERS_VIEW)->name('users.index');
    Route::get('/users/create', ViewUserCreateController::class)->middleware('can:' . Permissions::USERS_CREATE)->name('users.create');
    Route::post('/users', ActionUserStoreController::class)->middleware('can:' . Permissions::USERS_CREATE)->name('users.store');
    Route::get('/users/{user}/edit', ViewUserEditController::class)->middleware('can:' . Permissions::USERS_UPDATE)->name('users.edit');
    Route::put('/users/{user}', ActionUserUpdateController::class)->middleware('can:' . Permissions::USERS_UPDATE)->name('users.update');
    Route::delete('/users/{user}', ActionUserDestroyController::class)->middleware('can:' . Permissions::USERS_DELETE)->name('users.destroy');
    Route::post('/users/{user}/unlock', ActionUserUnlockController::class)->middleware('can:' . Permissions::USERS_UNLOCK)->name('users.unlock');
    Route::post('/users/{user}/status', ActionUserToggleStatusController::class)->middleware('can:' . Permissions::USERS_UPDATE)->name('users.status');

    Route::get('/roles', ViewRoleIndexController::class)->middleware('can:' . Permissions::ROLES_VIEW)->name('roles.index');
    Route::get('/roles/create', ViewRoleCreateController::class)->middleware('can:' . Permissions::ROLES_CREATE)->name('roles.create');
    Route::post('/roles', ActionRoleStoreController::class)->middleware('can:' . Permissions::ROLES_CREATE)->name('roles.store');
    Route::get('/roles/{role}/edit', ViewRoleEditController::class)->middleware('can:' . Permissions::ROLES_UPDATE)->name('roles.edit');
    Route::put('/roles/{role}', ActionRoleUpdateController::class)->middleware('can:' . Permissions::ROLES_UPDATE)->name('roles.update');
    Route::delete('/roles/{role}', ActionRoleDestroyController::class)->middleware('can:' . Permissions::ROLES_DELETE)->name('roles.destroy');
});
