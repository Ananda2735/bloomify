<?php

use App\Models\Product;
use Illuminate\Support\Facades\Route;

// HALAMAN HOME
Route::get('/', function () {
    $products = Product::with('category')
        ->where('status', 'active')
        ->where('stock', '>', 0)
        ->latest()
        ->get();

    return view('home', compact('products'));
})->name('home');

// HALAMAN KATALOG
Route::get('/katalog', function () {
    $products = Product::with('category')
        ->where('status', 'active')
        ->where('stock', '>', 0)
        ->latest()
        ->get();

    return view('catalog', compact('products'));
})->name('catalog');

// HALAMAN LOGIN
Route::get('/login', function () {
    return view('login');
})->name('login');

// HALAMAN DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// HALAMAN REGISTER
Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/keranjang', function () {
    return view('keranjang');
});

Route::get('/pesanan', function () {
    return view('pesanan');
});

Route::get('/checkout', function () {
    return view('checkout');
});
