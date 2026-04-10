<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Models\Product;

// Halaman Utama (Katalog)
Route::get('/', [OrderController::class, 'index'])->name('home');

// Halaman Detail Produk
Route::get('/product/{id}', [OrderController::class, 'show'])->name('product.show');

Auth::routes();
Route::get('/home', function() { return redirect('/'); });

// Route Customer (Harus Login)
Route::middleware(['auth'])->group(function () {
    Route::post('/cart/add/{id}', [OrderController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart', [OrderController::class, 'cart'])->name('cart.index');
    Route::delete('/cart/remove/{id}', [OrderController::class, 'removeFromCart'])->name('cart.remove');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/orders', [OrderController::class, 'history'])->name('orders.history');
});

// Route Admin (Harus Login & Role Admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/dashboard/status/{id}', [AdminController::class, 'updateStatus'])->name('status.update');
    
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    
    Route::get('/products', [AdminController::class, 'products'])->name('products');
    Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
    Route::delete('/products/{id}', [AdminController::class, 'destroyProduct'])->name('products.destroy');

    // ---> INI ROUTE EDIT PRODUKNYA <---
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('products.update');
});