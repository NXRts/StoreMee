@extends('layouts.app')

@section('title', $product->name . ' - StoreMee')

@section('content')
<div class="bg-[#F8FAFC] py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb Navigation -->
        <nav class="flex text-sm text-gray-500 mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-primary transition-colors font-medium">Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <a href="{{ route('products.index') }}" class="ml-1 md:ml-2 hover:text-primary transition-colors font-medium">Koleksi Pakaian</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        <span class="ml-1 md:ml-2 text-gray-400 font-semibold">{{ $product->name }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-6 md:p-12 lg:grid lg:grid-cols-2 lg:gap-16 items-start">
            
            <!-- Left Panel: Product Image -->
            <div class="relative animate-fade-in mb-8 lg:mb-0">
                <div class="rounded-2xl overflow-hidden shadow-md aspect-[4/5] relative bg-neutral-50">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    
                    <!-- Badges -->
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if($product->is_best_seller)
                            <span class="bg-primary text-white text-xs font-bold px-3.5 py-1 rounded-full shadow-md tracking-wider">BEST SELLER</span>
                        @endif
                        @if($product->is_new_arrival)
                            <span class="bg-accent text-white text-xs font-bold px-3.5 py-1 rounded-full shadow-md tracking-wider">NEW ARRIVAL</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Panel: Product Details -->
            <div class="animate-fade-in flex flex-col justify-between h-full" style="animation-delay: 0.2s;">
                <div>
                    <span class="text-xs font-semibold text-primary uppercase tracking-widest block mb-2">{{ $product->category->name }}</span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-accent leading-tight mb-4">{{ $product->name }}</h1>
                    
                    <div class="mb-6">
                        <span class="text-xs text-gray-400 block mb-1">Harga Premium</span>
                        <span class="text-4xl font-black text-secondary tracking-tight">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>

                    <hr class="border-neutral-100 my-6">

                    <!-- Description -->
                    <div class="prose prose-sm text-gray-600 mb-8 leading-relaxed">
                        <h3 class="text-lg font-bold text-gray-800 mb-2.5">Deskripsi Produk</h3>
                        <p class="whitespace-pre-line">{{ $product->description }}</p>
                    </div>
                </div>

                <!-- Form Add to Cart -->
                <form action="{{ route('cart.add') }}" method="POST" data-ajax-cart="true" class="border-t border-neutral-100 pt-8 mt-6">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="flex flex-col sm:flex-row gap-4 items-stretch sm:items-center">
                        <div class="w-full sm:w-36 flex-shrink-0">
                            <label class="sr-only">Jumlah</label>
                            <div class="flex items-center border border-gray-200 rounded-2xl overflow-hidden bg-neutral-50 px-2 py-1">
                                <button type="button" class="w-10 h-10 flex items-center justify-center bg-transparent text-gray-500 hover:text-black font-bold text-lg" onclick="const qy = document.getElementById('quantity'); qy.value = Math.max(1, parseInt(qy.value) - 1)">-</button>
                                <input type="number" id="quantity" name="quantity" value="1" min="1" class="w-full text-center bg-transparent border-0 focus:ring-0 text-gray-800 font-extrabold text-sm py-2">
                                <button type="button" class="w-10 h-10 flex items-center justify-center bg-transparent text-gray-500 hover:text-black font-bold text-lg" onclick="const qy = document.getElementById('quantity'); qy.value = parseInt(qy.value) + 1">+</button>
                            </div>
                        </div>
                        
                        <button type="submit" class="flex-grow bg-primary hover:bg-secondary text-white font-bold py-4 px-8 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 flex justify-center items-center gap-2 hover:-translate-y-0.5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Masukkan Keranjang
                        </button>
                    </div>
                </form>

                <!-- Value Proposition Trust Badges -->
                <div class="mt-8 grid grid-cols-2 gap-4 text-xs font-semibold text-gray-500 bg-neutral-50 p-4 rounded-2xl border border-neutral-100">
                    <div class="flex items-center gap-2.5">
                        <div class="p-2 bg-emerald-50 text-primary rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <span>100% Produk Original</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <div class="p-2 bg-emerald-50 text-primary rounded-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <span>Pembayaran Aman</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
