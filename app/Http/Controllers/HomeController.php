<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('status', 'active')
            ->with('primaryImage')
            ->latest()
            ->take(6)
            ->get();

        $categories = Product::where('status', 'active')
            ->select('category')
            ->distinct()
            ->pluck('category');

        return view('user.home', compact('featuredProducts', 'categories'));
    }
}
