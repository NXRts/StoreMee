@extends('layouts.app')

@section('title', $product->name . ' - StoreMee')

@section('content')
<div class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if(session('success'))
            <div class="mb-8 bg-green-50 border-l-4 border-primary p-4 rounded-r-lg max-w-2xl">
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

        <div class="lg:grid lg:grid-cols-2 lg:gap-12 items-start">
            <!-- Product Image -->
            <div class="relative animate-fade-in mb-8 lg:mb-0">
                <div class="rounded-2xl overflow-hidden shadow-xl border border-gray-100 aspect-[4/5] relative">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if($product->is_best_seller)
                            <span class="bg-primary text-white text-sm font-bold px-4 py-1.5 rounded-full shadow">Best Seller</span>
                        @endif
                        @if($product->is_new_arrival)
                            <span class="bg-accent text-white text-sm font-bold px-4 py-1.5 rounded-full shadow">New Arrival</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Product Details -->
            <div class="animate-fade-in" style="animation-delay: 0.2s;">
                <nav class="flex text-sm text-gray-500 mb-4" aria-label="Breadcrumb">
                    <ol class="inline-flex items-center space-x-1 md:space-x-3">
                        <li class="inline-flex items-center">
                            <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                <a href="{{ route('products.index') }}" class="ml-1 hover:text-primary md:ml-2">Produk</a>
                            </div>
                        </li>
                        <li aria-current="page">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                <span class="ml-1 text-gray-400 md:ml-2">{{ $product->category->name }}</span>
                            </div>
                        </li>
                    </ol>
                </nav>

                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-2">{{ $product->name }}</h1>
                <p class="text-lg text-primary font-medium mb-6">{{ $product->category->name }}</p>
                
                <div class="mb-8">
                    <span class="text-4xl font-bold text-accent tracking-tight">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                </div>

                <div class="prose prose-sm sm:prose text-gray-600 mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Deskripsi Produk</h3>
                    <p>{{ $product->description }}</p>
                </div>

                <form action="{{ route('cart.add') }}" method="POST" class="mt-8 border-t border-gray-200 pt-8">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center">
                        <div class="w-32">
                            <label for="quantity" class="sr-only">Jumlah</label>
                            <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden bg-white">
                                <button type="button" class="px-3 py-3 bg-gray-50 text-gray-600 hover:bg-gray-100 transition-colors" onclick="document.getElementById('quantity').value = Math.max(1, parseInt(document.getElementById('quantity').value) - 1)">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" class="w-full text-center border-0 focus:ring-0 text-gray-900 font-medium py-3">
                                <button type="button" class="px-3 py-3 bg-gray-50 text-gray-600 hover:bg-gray-100 transition-colors" onclick="document.getElementById('quantity').value = parseInt(document.getElementById('quantity').value) + 1">+</button>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full sm:flex-1 bg-primary hover:bg-secondary text-white font-bold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 flex justify-center items-center gap-2 hover:-translate-y-1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Tambah ke Keranjang
                        </button>
                    </div>
                </form>

                <div class="mt-8 flex items-center justify-center sm:justify-start gap-4 text-sm text-gray-500">
                    <div class="flex items-center gap-1">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        <span>100% Original</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        <span>Pembayaran Aman</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
