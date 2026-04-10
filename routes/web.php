<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', [HomeController::class, 'index']);
// Route untuk list semua produk
Route::get('/katalog-produk', [ProductController::class, 'index'])->name('products.index');
// Route untuk detail produk (opsional, buat nanti)
Route::get('/katalog-produk/{slug}', [ProductController::class, 'show'])->name('products.show');