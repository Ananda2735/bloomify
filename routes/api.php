<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderDetailController;

// API Kategori Bunga
Route::apiResource('categories', CategoryController::class);

// API Produk Bucket Bunga
Route::apiResource('products', ProductController::class);

// API Pesanan
Route::apiResource('orders', OrderController::class);

// API Pembayaran
Route::apiResource('payments', PaymentController::class);

// API Chat Pembeli dan Penjual
Route::apiResource('messages', MessageController::class);

// API Pengiriman dan Kurir
Route::apiResource('deliveries', DeliveryController::class);

// API Keranjang Belanja
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/items', [CartController::class, 'store']);
Route::get('/cart/{cart}', [CartController::class, 'show']);
Route::put('/cart/items/{cart}', [CartController::class, 'update']);
Route::delete('/cart/items/{cart}', [CartController::class, 'destroy']);

// API Detail Pesanan
Route::apiResource('order-details', OrderDetailController::class);