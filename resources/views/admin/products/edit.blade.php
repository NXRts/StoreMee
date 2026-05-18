@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')

@section('content')
<div class="max-w-4xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
    <h3 class="text-lg font-bold text-gray-800 mb-6">Ubah Produk</h3>
    
    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Side -->
            <div class="space-y-6">
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk</label>
                    <input type="text" name="name" id="name" required value="{{ old('name', $product->name) }}" placeholder="Contoh: Kaos Polos Hitam XL" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                    <select name="category_id" id="category_id" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rupiah)</label>
                    <input type="number" name="price" id="price" required value="{{ old('price', (int) $product->price) }}" placeholder="Contoh: 75000" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    @error('price')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Right Side -->
            <div class="space-y-6">
                <div>
                    <label for="image_url" class="block text-sm font-semibold text-gray-700 mb-2">URL Gambar Produk</label>
                    <input type="url" name="image_url" id="image_url" required value="{{ old('image_url', $product->image_url) }}" placeholder="Contoh: https://images.unsplash.com/..." class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
                    @error('image_url')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-4 pt-4">
                    <label class="block text-sm font-semibold text-gray-700">Penanda / Tag Produk</label>
                    <div class="flex flex-col gap-3">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_best_seller" value="1" {{ old('is_best_seller', $product->is_best_seller) ? 'checked' : '' }} class="rounded text-primary focus:ring-primary border-gray-300 h-4 w-4">
                            <span class="ml-2 text-sm text-gray-700">Tandai sebagai **Best Seller**</span>
                        </label>
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_new_arrival" value="1" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }} class="rounded text-primary focus:ring-primary border-gray-300 h-4 w-4">
                            <span class="ml-2 text-sm text-gray-700">Tandai sebagai **New Arrival**</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Produk</label>
            <textarea name="description" id="description" rows="5" required placeholder="Tuliskan spesifikasi, ukuran, bahan, dan kecocokan produk disini..." class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.products.index') }}" class="inline-flex items-center justify-center px-5 py-3 border border-gray-300 text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-neutral-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-md hover:shadow-lg transition-all">
                Perbarui Produk
            </button>
        </div>
    </form>
</div>
@endsection
