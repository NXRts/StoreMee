@extends('layouts.app')

@section('title', 'Produk - StoreMee')

@section('content')
<div class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-accent">Koleksi Produk</h1>
                <p class="text-gray-500 mt-2">Temukan pakaian terbaik untuk gaya Anda</p>
            </div>
            
            <!-- Filter Kategori -->
            <div class="relative">
                <form action="{{ route('products.index') }}" method="GET" class="flex gap-2">
                    <select name="category" onchange="this.form.submit()" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-primary focus:border-primary sm:text-sm rounded-lg border bg-white shadow-sm cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ $selectedCategory == $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-green-50 border-l-4 border-primary p-4 rounded-r-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-primary" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700 font-medium">
                            {{ session('success') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($products as $product)
            <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1">
                <div class="relative overflow-hidden aspect-[4/5]">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-3 left-3 flex flex-col gap-2">
                        @if($product->is_best_seller)
                            <span class="bg-primary text-white text-xs font-bold px-3 py-1 rounded-full shadow">Best Seller</span>
                        @endif
                        @if($product->is_new_arrival)
                            <span class="bg-accent text-white text-xs font-bold px-3 py-1 rounded-full shadow">New</span>
                        @endif
                    </div>
                </div>
                <div class="p-5">
                    <a href="{{ route('products.show', $product->slug) }}">
                        <h3 class="text-lg font-bold text-gray-800 mb-1 group-hover:text-primary transition-colors line-clamp-1">{{ $product->name }}</h3>
                    </a>
                    <p class="text-sm text-gray-500 mb-3">{{ $product->category->name }}</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-xl font-bold text-accent">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <button type="submit" class="bg-gray-100 hover:bg-primary text-gray-600 hover:text-white p-2 rounded-full transition-colors duration-300 shadow-sm" title="Tambah ke Keranjang">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full py-20 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <h3 class="text-lg font-medium text-gray-900">Tidak ada produk</h3>
                <p class="text-gray-500 mt-1">Belum ada produk yang tersedia di kategori ini.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection
