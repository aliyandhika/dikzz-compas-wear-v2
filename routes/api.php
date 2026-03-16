<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

// Route Webhook Xendit (CSRF harus dimatikan untuk route ini)
Route::post('/xendit/callback', [OrderController::class, 'webhook']);