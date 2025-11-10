<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
Route::post('/products', [ProductController::class, 'store']);

Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add/{id}', [CartController::class, 'add']);
Route::post('/cart/plus/{id}', [CartController::class, 'plus']);
Route::post('/cart/minus/{id}', [CartController::class, 'minus']);
Route::delete('/cart/discard/{id}', [CartController::class, 'discard']);
Route::post('/cart/checkout', [CartController::class, 'checkout']);
