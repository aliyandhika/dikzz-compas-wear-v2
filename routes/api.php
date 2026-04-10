<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

// Cukup tulis '/webhook' aja, jangan '/api/webhook'
// Karena file ini otomatis nambahin awalan '/api' dari sananya.
Route::post('/webhook', [OrderController::class, 'webhook']);