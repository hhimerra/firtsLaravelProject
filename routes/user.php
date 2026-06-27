<?php

use App\Http\Controllers\User\IndexController;
use App\Http\Controllers\User\CreateController;
use App\Http\Controllers\User\StoreController;
use App\Http\Controllers\User\ShowController;
use App\Http\Controllers\User\EditController;
use App\Http\Controllers\User\UpdateController;
use App\Http\Controllers\User\DestroyController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->middleware(['auth', \App\Http\Middleware\logger::class])->group(function () {
    Route::get('/', IndexController::class)->name('users.index');
    Route::get('/create', CreateController::class)->name('users.create');
    Route::post('/', StoreController::class)->name('users.store');
    Route::get('/{company_user}', ShowController::class)->name('users.show');
    Route::get('/{company_user}/edit', EditController::class)->name('users.edit');
    Route::match(['PUT', 'PATCH'], '/{company_user}', UpdateController::class)->name('users.update');
    Route::delete('/{company_user}', DestroyController::class)->name('users.destroy');
});
