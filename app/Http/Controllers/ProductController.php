<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // Kita ambil semua produk, bisa juga pakai paginate(12) kalau produknya banyak
        $products = Product::all(); 
        return view('products.index', compact('products'));
    }
}