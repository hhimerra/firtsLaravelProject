<?php
use App\Http\Controllers\Address\IndexController;
use App\Http\Controllers\Address\CreateController;
use App\Http\Controllers\Address\StoreController;
use App\Http\Controllers\Address\ShowController;
use App\Http\Controllers\Address\EditController;
use App\Http\Controllers\Address\UpdateController;
use App\Http\Controllers\Address\DestroyController;
use Illuminate\Support\Facades\Route;
Route::prefix('addresses')->middleware(['auth', \App\Http\Middleware\logger::class])->group(function () {
    Route::get('/', IndexController::class)->name('addresses.index');
    Route::get('/create', CreateController::class)->name('addresses.create');
    Route::post('/', StoreController::class)->name('addresses.store');
    Route::get('/{company_address}', ShowController::class)->name('addresses.show');
    Route::get('/{company_address}/edit', EditController::class)->name('addresses.edit');
    Route::match(['PUT', 'PATCH'], '/{company_address}', UpdateController::class)->name('addresses.update');
    Route::delete('/{company_address}', DestroyController::class)->name('addresses.destroy');
});


