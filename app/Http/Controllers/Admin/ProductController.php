<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::getData();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price' => 'required|numeric|min:0',
            'image_url' => 'required|url',
            'description' => 'required|string',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'image_url.required' => 'URL Gambar produk wajib diisi.',
            'image_url.url' => 'Format URL Gambar tidak valid.',
            'description.required' => 'Deskripsi wajib diisi.',
        ]);

        $products = Product::getData();
        $slug = Str::slug($request->name);

        if ($products->firstWhere('slug', $slug)) {
            return redirect()->back()->withErrors(['name' => 'Produk dengan nama serupa sudah ada.'])->withInput();
        }

        $newId = $products->max('id') ? $products->max('id') + 1 : 1;
        
        $newProduct = new Product(
            $newId,
            (int) $request->category_id,
            $request->name,
            (float) $request->price,
            $request->image_url,
            $request->has('is_best_seller') ? true : false,
            $request->has('is_new_arrival') ? true : false,
            $request->description
        );

        $products->push($newProduct);
        Product::saveAll($products);

        return redirect()->route('admin.products.index')->with('success', 'Produk "' . $request->name . '" berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $products = Product::getData();
        $product = $products->firstWhere('id', $id);
        if (!$product) abort(404);

        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'price' => 'required|numeric|min:0',
            'image_url' => 'required|url',
            'description' => 'required|string',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'price.required' => 'Harga wajib diisi.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'image_url.required' => 'URL Gambar produk wajib diisi.',
            'image_url.url' => 'Format URL Gambar tidak valid.',
            'description.required' => 'Deskripsi wajib diisi.',
        ]);

        $products = Product::getData();
        $product = $products->firstWhere('id', $id);
        if (!$product) abort(404);

        $slug = Str::slug($request->name);

        // Check if unique
        $existing = $products->firstWhere('slug', $slug);
        if ($existing && $existing->id != $id) {
            return redirect()->back()->withErrors(['name' => 'Produk dengan nama serupa sudah ada.'])->withInput();
        }

        $product->name = $request->name;
        $product->slug = $slug;
        $product->category_id = (int) $request->category_id;
        $product->price = (float) $request->price;
        $product->image_url = $request->image_url;
        $product->is_best_seller = $request->has('is_best_seller') ? true : false;
        $product->is_new_arrival = $request->has('is_new_arrival') ? true : false;
        $product->description = $request->description;

        Product::saveAll($products);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $products = Product::getData();
        $product = $products->firstWhere('id', $id);
        if (!$product) abort(404);

        $filtered = $products->reject(function($prod) use ($id) {
            return $prod->id == $id;
        });

        Product::saveAll($filtered);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
