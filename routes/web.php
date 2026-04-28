<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ========== OLSHOP ROUTES ==========
Route::prefix('olshop')->name('olshop.')->group(function () {
    Route::get('/', function () {
        return view('olshop.index');
    })->name('index');
});
