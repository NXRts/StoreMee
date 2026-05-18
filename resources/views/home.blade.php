@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="lg:grid lg:grid-cols-2 lg:gap-8 items-center">
                <div class="mb-12 lg:mb-0 animate-fade-in">
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-accent leading-tight mb-6">
                        Tampil Gaya & Percaya Diri Setiap Hari
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 max-w-lg">
                        Temukan koleksi pakaian pria terbaru yang dirancang untuk kenyamanan dan gaya modern. Dari pakaian kasual hingga formal, kami punya semuanya untuk Anda.
                    </p>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-medium text-white bg-primary hover:bg-secondary rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        Belanja Sekarang
                        <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                </div>
                <div class="relative animate-fade-in" style="animation-delay: 0.2s;">
                    <img src="https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?w=800&q=80" alt="Men's Fashion" class="rounded-2xl shadow-2xl object-cover h-[500px] w-full">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent rounded-2xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Section -->
    <section class="py-16 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-accent mb-10 text-center relative pb-4">
                Kategori Pilihan
                <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-primary rounded"></span>
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group relative rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 h-48 bg-white flex items-center justify-center">
                    <div class="text-center z-10 transform group-hover:scale-110 transition-transform duration-300">
                        <h3 class="text-xl font-bold text-gray-800 group-hover:text-primary transition-colors">{{ $category->name }}</h3>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Banner Promo -->
    <section class="py-12 bg-secondary text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-white opacity-10 rounded-full blur-2xl"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <span class="inline-block px-3 py-1 bg-white text-secondary text-xs font-bold rounded-full mb-3 uppercase tracking-wider">Promo Spesial</span>
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Gratis Ongkir ke Seluruh Indonesia!</h2>
            <p class="text-lg text-green-100 max-w-2xl mx-auto">Nikmati pengiriman gratis untuk setiap pembelanjaan di atas <strong>Rp 200.000</strong>. Tunggu apa lagi? Lengkapi koleksi pakaian Anda sekarang.</p>
        </div>
    </section>

    <!-- Best Seller Section -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-accent mb-10 text-center relative pb-4">
                Produk Terlaris
                <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-primary rounded"></span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($bestSellers as $product)
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1">
                    <div class="relative overflow-hidden aspect-[4/5]">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3 flex flex-col gap-2">
                            <span class="bg-primary text-white text-xs font-bold px-3 py-1 rounded-full shadow">Best Seller</span>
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
                @endforeach
            </div>
            <div class="text-center mt-12">
                <a href="{{ route('products.index') }}" class="inline-block text-primary font-semibold hover:text-secondary hover:underline transition-all">Lihat Semua Produk &rarr;</a>
            </div>
        </div>
    </section>

    <!-- New Arrival Section -->
    <section class="py-16 bg-background">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-accent mb-10 text-center relative pb-4">
                Koleksi Terbaru
                <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-20 h-1 bg-primary rounded"></span>
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($newArrivals as $product)
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1">
                    <div class="relative overflow-hidden aspect-[4/5]">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3 flex flex-col gap-2">
                            <span class="bg-accent text-white text-xs font-bold px-3 py-1 rounded-full shadow">New</span>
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
                                <button type="submit" class="bg-gray-100 hover:bg-primary text-gray-600 hover:text-white p-2 rounded-full transition-colors duration-300 shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
