<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $bestSellers = Product::where('is_best_seller', true)->take(4)->values();
        $newArrivals = Product::where('is_new_arrival', true)->take(4)->values();
        $categories = Category::all();

        return view('home', compact('bestSellers', 'newArrivals', 'categories'));
    }
}
