<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderDetailController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| BLOOMIFY API ROUTES
|--------------------------------------------------------------------------
*/

// ========================================
// 1. AUTENTIKASI PUBLIK
// ========================================

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ========================================
// 2. PRODUK PUBLIK
// ========================================

Route::get('/products', [ProductController::class, 'index']);

// ========================================
// 3. ROUTE PENGGUNA LOGIN
// ========================================

Route::middleware('auth:sanctum')->group(function () {
    // ====================================
    // AUTENTIKASI
    // ====================================
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // ====================================
    // ADMIN - MANAJEMEN PENGGUNA
    // ====================================
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
    });

    // ====================================
    // KATEGORI
    // ====================================
    Route::apiResource('categories', CategoryController::class);

    // ====================================
    // PRODUK
    // ====================================
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::patch('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    // ====================================
    // KERANJANG
    // ====================================
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/items', [CartController::class, 'store']);
        Route::get('/{cart}', [CartController::class, 'show']);
        Route::put('/items/{cart}', [CartController::class, 'update']);
        Route::delete('/items/{cart}', [CartController::class, 'destroy']);
    });

    // ====================================
    // PESANAN
    // ====================================
    Route::apiResource('orders', OrderController::class);

    // ====================================
    // DETAIL PESANAN
    // ====================================
    Route::apiResource('order-details', OrderDetailController::class);

    // ====================================
    // PEMBAYARAN
    // ====================================
    Route::apiResource('payments', PaymentController::class);

    // ====================================
    // PENGIRIMAN
    // ====================================
    Route::apiResource('deliveries', DeliveryController::class);

    // ====================================
    // CHAT
    // ====================================
    Route::apiResource('messages', MessageController::class);

    // ====================================
    // TEST ROLE ADMIN
    // ====================================
    Route::middleware('role:admin')->get('/admin/test', fn (): JsonResponse => response()->json([
        'success' => true,
        'message' => 'Selamat datang Admin Bloomify!',
    ], 200));

    // ====================================
    // TEST ROLE SELLER
    // ====================================
    Route::middleware('role:seller')->get('/seller/test', fn (): JsonResponse => response()->json([
        'success' => true,
        'message' => 'Selamat datang Penjual Bloomify!',
    ], 200));

    // ====================================
    // TEST ROLE BUYER
    // ====================================
    Route::middleware('role:buyer')->get('/buyer/test', fn (): JsonResponse => response()->json([
        'success' => true,
        'message' => 'Selamat datang Pembeli Bloomify!',
    ], 200));

    // ====================================
    // TEST ROLE COURIER
    // ====================================
    Route::middleware('role:courier')->get('/courier/test', fn (): JsonResponse => response()->json([
        'success' => true,
        'message' => 'Selamat datang Kurir Bloomify!',
    ], 200));
});
