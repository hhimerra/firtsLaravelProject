<?php
use App\Http\Controllers\Client\IndexController;
use App\Http\Controllers\Client\CreateController;
use App\Http\Controllers\Client\StoreController;
use Illuminate\Support\Facades\Route;
Route::get('client', IndexController::class)->name('client.index');
Route::get('client/create', CreateController::class)->name('client.create');
Route::post('client', StoreController::class)->name('client.store');
