<?php

use App\Http\Controllers\User\IndexController;
use App\Http\Controllers\User\CreateController;
use App\Http\Controllers\User\StoreController;
use App\Http\Controllers\User\ShowController;
use App\Http\Controllers\User\EditController;
use App\Http\Controllers\User\UpdateController;
use App\Http\Controllers\User\DestroyController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->middleware('auth')->group(function () {
    Route::get('/', IndexController::class)->name('users.index');
    Route::get('/create', CreateController::class)->name('users.create');
    Route::post('/', StoreController::class)->name('users.store');
    Route::get('/{user}', ShowController::class)->name('users.show');
    Route::get('/{user}/edit', EditController::class)->name('users.edit');
    Route::match(['PUT', 'PATCH'], '/{user}', UpdateController::class)->name('users.update');
    Route::delete('/{user}', DestroyController::class)->name('users.destroy');
});
