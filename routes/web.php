<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman Katalog Utama (Bisa dilihat semua pengunjung)
Route::get('/', function () {
    $products = Product::with('category')->latest()->get();
    return view('welcome', compact('products'));
})->name('catalog');

Auth::routes();

Route::get('/home', function () {
    return redirect()->route('catalog');
})->name('home');

// Fitur yang mewajibkan Login
Route::middleware(['auth'])->group(function () {
    Route::resource('orders', OrderController::class);

    // Master data hanya untuk admin
    Route::middleware(['admin'])->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('materials', MaterialController::class);
        Route::resource('products', ProductController::class);
    });
});