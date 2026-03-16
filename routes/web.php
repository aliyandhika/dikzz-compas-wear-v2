<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

// Halaman Depan (Katalog)
Route::get('/', [OrderController::class, 'index']);

// Auth (Bawaan Laravel Breeze/UI atau Manual)
//Auth::routes(); 

// Halaman Checkout (Harus Login)
Route::middleware('auth')->group(function () {
    Route::get('/checkout/{id}', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/home', [OrderController::class, 'index'])->name('home'); // Redirect login ke sini
});
Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
