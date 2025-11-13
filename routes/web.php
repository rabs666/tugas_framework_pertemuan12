<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BbrpController;

Route::get('/', function () {
    return view('welcome');
});

// Routes untuk BBRP menggunakan Query Builder
Route::resource('bbrp', BbrpController::class);

// Routes tambahan untuk contoh Raw Query dan Advanced Query
Route::get('bbrp-raw-query', [BbrpController::class, 'rawQueryExample'])->name('bbrp.raw');
Route::get('bbrp-advanced-query', [BbrpController::class, 'advancedQueryExample'])->name('bbrp.advanced');
