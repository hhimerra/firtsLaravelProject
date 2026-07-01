<?php
use App\Http\Controllers\Client\IndexController;
use App\Http\Controllers\Client\CreateController;
use App\Http\Controllers\Client\StoreController;
use Illuminate\Support\Facades\Route;
Route::get('Client', IndexController::class)->name('client.index');
Route::get('Client/create', CreateController::class)->name('client.create');
Route::post('Client', StoreController::class)->name('client.store');
