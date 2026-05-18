<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori tidak boleh lebih dari 255 karakter.'
        ]);

        $categories = Category::all();
        $slug = Str::slug($request->name);

        if ($categories->firstWhere('slug', $slug)) {
            return redirect()->back()->withErrors(['name' => 'Kategori dengan nama serupa sudah ada.'])->withInput();
        }

        $newId = $categories->max('id') ? $categories->max('id') + 1 : 1;
        $newCategory = new Category($newId, $request->name, $slug);
        
        $categories->push($newCategory);
        Category::saveAll($categories);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori "' . $request->name . '" berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $categories = Category::all();
        $category = $categories->firstWhere('id', $id);
        if (!$category) abort(404);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori tidak boleh lebih dari 255 karakter.'
        ]);

        $categories = Category::all();
        $category = $categories->firstWhere('id', $id);
        if (!$category) abort(404);

        $slug = Str::slug($request->name);

        // Check if unique
        $existing = $categories->firstWhere('slug', $slug);
        if ($existing && $existing->id != $id) {
            return redirect()->back()->withErrors(['name' => 'Kategori dengan nama serupa sudah ada.'])->withInput();
        }

        $category->name = $request->name;
        $category->slug = $slug;

        Category::saveAll($categories);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $categories = Category::all();
        $category = $categories->firstWhere('id', $id);
        if (!$category) abort(404);

        // Check if there are products in this category
        $products = Product::getData();
        if ($products->firstWhere('category_id', $id)) {
            return redirect()->route('admin.categories.index')->with('error', 'Kategori tidak bisa dihapus karena masih memiliki produk di dalamnya.');
        }

        $filtered = $categories->reject(function($cat) use ($id) {
            return $cat->id == $id;
        });

        Category::saveAll($filtered);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
