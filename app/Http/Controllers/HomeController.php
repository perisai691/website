<?php

namespace App\Http\Controllers;

use App\Models\BusinessUnit;
use App\Models\Service;
use App\Models\Team;
use App\Models\Gallery;
use App\Models\Product;
use App\Models\Partner;
use App\Models\Article; // 1. Tambahkan ini!
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() 
    {
        return view('welcome', [
            'units'            => BusinessUnit::all(),
            'services'         => Service::all(),
            'featuredProducts' => Product::where('is_featured', true)->get(),
            'teams'            => Team::all(),
            'partners'         => Partner::all(),
            'galleries'        => Gallery::all(),
            'articles'         => Article::latest()->take(3)->get(), // 2. Tambahkan ini! Ambil 3 terbaru.
        ]);
    }
}