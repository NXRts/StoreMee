<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::getData();
        $selectedCategory = '';

        if ($request->has('category') && $request->category != '') {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $products = $products->where('category_id', $category->id);
                $selectedCategory = $category->slug;
            }
        }

        // Mock pagination
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 12;
        $currentItems = $products->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedProducts = new LengthAwarePaginator($currentItems, $products->count(), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => $request->query(),
        ]);

        $categories = Category::all();

        return view('products.index', [
            'products' => $paginatedProducts,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory
        ]);
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)->first();
        if (!$product) abort(404);
        
        return view('products.show', compact('product'));
    }
}
