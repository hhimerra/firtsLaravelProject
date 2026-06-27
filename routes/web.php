<?php
use App\Http\Controllers\Login\IndexController as LoginIndex;
use App\Http\Controllers\Login\LoginController as LoginStore;

use App\Http\Controllers\Account\IndexController as AccountIndex;
use App\Http\Controllers\Account\UpdateController as AccountUpdate;

use App\Http\Controllers\Status\ShowController as StatusShow;
use App\Http\Controllers\Status\EditController as StatusEdit;
use App\Http\Controllers\Status\UpdateController as StatusUpdate;

use Illuminate\Support\Facades\Route;


Route::get('/login', LoginIndex::class)->name('login');
Route::post('/login', LoginStore::class)->name('login.store');


Route::prefix('main')->group(function () {

    // Профиль админа
    Route::get('/myaccount', AccountIndex::class)->name('index.myaccount')->middleware(['auth', \App\Http\Middleware\logger::class]);
    Route::patch('/myaccount', AccountUpdate::class)->name('index.myaccount.update')->middleware(['auth', \App\Http\Middleware\logger::class]);


    Route::prefix('request/status')->group(function () {
        Route::get('/{id}', StatusShow::class)->name('request.status.show');
        Route::get('/{id}/edit', StatusEdit::class)->name('request.status.edit');
        Route::match(['PUT', 'PATCH'], '/{id}', StatusUpdate::class)->name('request.status.update');
    });

});

Route::fallback(function () {
    return view('404');
});
