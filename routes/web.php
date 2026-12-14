<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BuyerController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\SellerController;
use Illuminate\Support\Facades\Route;

// Guest-only & Public Landing Page (Katalog & Checkout terkunci sebelum login)
Route::get('/', [AuthController::class, 'landing'])->name('landing');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Chatting (Pembeli <-> Admin / Penjual)
Route::middleware(['auth', 'role:pembeli,penjual,admin'])->group(function () {
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat', [ChatController::class, 'send'])->name('chat.send');
});

// Role: Pembeli
Route::middleware(['auth', 'role:pembeli'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/catalog', [BuyerController::class, 'catalog'])->name('catalog');
    Route::post('/checkout', [BuyerController::class, 'checkout'])->name('checkout');
    Route::post('/order', [BuyerController::class, 'placeOrder'])->name('order.place');
    Route::get('/orders', [BuyerController::class, 'orders'])->name('orders');
    Route::get('/topup', [BuyerController::class, 'topup'])->name('topup');
    Route::post('/topup', [BuyerController::class, 'storeTopup'])->name('topup.store');
    Route::post('/orders/{order}/pay', [BuyerController::class, 'confirmPayment'])->name('orders.pay');
    Route::post('/orders/{order}/cancel', [BuyerController::class, 'cancelOrder'])->name('orders.cancel');
    Route::post('/orders/{order}/review', [BuyerController::class, 'storeReview'])->name('orders.review');
});

// Role: Penjual & Admin (Manajemen Produk & Pesanan)
Route::middleware(['auth', 'role:penjual,admin'])->group(function () {
    Route::post('/products', [SellerController::class, 'storeProduct'])->name('products.store');
    Route::patch('/products/{product}/stock', [SellerController::class, 'updateStock'])->name('products.stock');
    Route::patch('/products/{product}/image', [SellerController::class, 'updateImage'])->name('products.image');
    Route::delete('/products/{product}', [SellerController::class, 'destroyProduct'])->name('products.destroy');
    Route::patch('/orders/{order}/status', [SellerController::class, 'updateOrderStatus'])->name('orders.status');
});

// Role: Penjual
Route::middleware(['auth', 'role:penjual'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
});

// Role: Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/export', [AdminController::class, 'exportExcel'])->name('export');
    Route::post('/withdraw', [AdminController::class, 'withdraw'])->name('withdraw');
    Route::post('/couriers', [AdminController::class, 'storeCourier'])->name('couriers.store');
});

// Role: Kurir
Route::middleware(['auth', 'role:kurir'])->prefix('courier')->name('courier.')->group(function () {
    Route::get('/dashboard', [CourierController::class, 'dashboard'])->name('dashboard');
    Route::patch('/orders/{order}/status', [CourierController::class, 'updateStatus'])->name('orders.status');
});
