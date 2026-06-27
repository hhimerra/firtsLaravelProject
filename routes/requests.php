<?php

use App\Http\Controllers\Request\IndexController;
use App\Http\Controllers\Request\CreateController;
use App\Http\Controllers\Request\StoreController;
use App\Http\Controllers\Request\ShowController;
use App\Http\Controllers\Request\EditController;
use App\Http\Controllers\Request\UpdateController;
use App\Http\Controllers\Request\DestroyController;
use Illuminate\Support\Facades\Route;

Route::prefix('requests')->middleware(['auth', \App\Http\Middleware\logger::class])->group(function () {
    Route::get('/', IndexController::class)->name('requests.index');
    Route::get('/create', CreateController::class)->name('requests.create');
    Route::post('/', StoreController::class)->name('requests.store');
    Route::get('/{company_request}', ShowController::class)->name('requests.show');
    Route::get('/{company_request}/edit', EditController::class)->name('requests.edit');
    Route::match(['PUT', 'PATCH'], '/{company_request}', UpdateController::class)->name('requests.update');
    Route::delete('/{company_request}', DestroyController::class)->name('requests.destroy');
});
