@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
            <div class="lg:grid lg:grid-cols-2 lg:gap-12 items-center">
                <div class="mb-12 lg:mb-0 animate-fade-in">
                    <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-neutral-100 text-primary text-xs font-bold rounded-full mb-6 uppercase tracking-widest">
                        Koleksi Premium 2026
                    </span>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-accent leading-tight mb-6">
                        Tampil Gaya & Percaya Diri Setiap Hari
                    </h1>
                    <p class="text-lg text-gray-600 mb-8 max-w-lg leading-relaxed">
                        Temukan koleksi pakaian pria terbaik yang dirancang untuk kenyamanan dan gaya modern Anda. Dari pakaian kasual santai hingga setelan semi-formal premium.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-primary hover:bg-secondary rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                            Belanja Sekarang
                            <svg class="ml-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#kategori" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-gray-700 bg-neutral-50 hover:bg-neutral-100 rounded-2xl transition-all duration-300">
                            Lihat Kategori
                        </a>
                    </div>
                </div>
                <div class="relative animate-fade-in" style="animation-delay: 0.2s;">
                    <img src="https://images.unsplash.com/photo-1617137984095-74e4e5e3613f?w=800&q=80" alt="Men's Fashion" class="rounded-3xl shadow-2xl object-cover h-[520px] w-full border border-neutral-100">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent rounded-3xl"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kategori Section -->
    @php
        $categoryImages = [
            'kaos' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=400&q=80',
            'kemeja' => 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=400&q=80',
            'celana' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400&q=80',
            'jaket' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&q=80'
        ];
    @endphp
    <section id="kategori" class="py-20 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-accent">Kategori Pilihan</h2>
                <p class="text-gray-500 mt-2">Pilih kategori pakaian yang sesuai dengan kebutuhan aktivitas harian Anda</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group relative rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 h-64 bg-neutral-100 flex items-end p-6 border border-neutral-200/50">
                    <img src="{{ $categoryImages[$category->slug] ?? 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=400&q=80' }}" alt="{{ $category->name }}" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                    <div class="relative z-10 w-full">
                        <h3 class="text-2xl font-extrabold text-white tracking-wide group-hover:text-primary transition-colors">{{ $category->name }}</h3>
                        <span class="text-xs text-neutral-300 font-bold tracking-widest uppercase mt-1.5 block">JELAJAHI &rarr;</span>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Banner Promo with Live Countdown -->
    <section class="py-16 bg-gradient-to-r from-accent to-secondary text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-64 h-64 bg-primary opacity-10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="text-center lg:text-left">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white/20 backdrop-blur-md text-white text-xs font-bold rounded-full mb-4 uppercase tracking-wider">
                    <span class="h-2 w-2 rounded-full bg-primary animate-ping"></span>
                    PROMO HARI INI
                </span>
                <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight leading-tight">Gratis Ongkir Ke Seluruh Indonesia!</h2>
                <p class="text-lg text-emerald-100 mt-4 max-w-2xl leading-relaxed">
                    Nikmati pengiriman gratis tanpa potongan ongkir untuk setiap pembelanjaan minimal <strong class="text-white text-xl">Rp200.000</strong>. Masukkan semua pakaian impianmu ke keranjang sekarang!
                </p>
            </div>
            
            <!-- Countdown Box -->
            <div class="flex-shrink-0 bg-white/10 backdrop-blur-md border border-white/20 p-6 rounded-3xl text-center w-full max-w-sm shadow-2xl">
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-300 mb-3">Sisa Waktu Promo Hari Ini</p>
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-black/30 p-4 rounded-2xl">
                        <span id="hours-timer" class="text-3xl md:text-4xl font-extrabold text-white block">00</span>
                        <span class="text-[10px] uppercase font-bold text-neutral-300 tracking-wider">Jam</span>
                    </div>
                    <div class="bg-black/30 p-4 rounded-2xl">
                        <span id="minutes-timer" class="text-3xl md:text-4xl font-extrabold text-white block">00</span>
                        <span class="text-[10px] uppercase font-bold text-neutral-300 tracking-wider">Menit</span>
                    </div>
                    <div class="bg-black/30 p-4 rounded-2xl">
                        <span id="seconds-timer" class="text-3xl md:text-4xl font-extrabold text-white block">00</span>
                        <span class="text-[10px] uppercase font-bold text-neutral-300 tracking-wider">Detik</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Best Seller Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-accent">Produk Terlaris</h2>
                <p class="text-gray-500 mt-2">Daftar pakaian pria terfavorit pilihan jutaan pembeli setia kami</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($bestSellers as $product)
                <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-500 hover:-translate-y-1.5 flex flex-col h-full">
                    <div class="relative overflow-hidden aspect-[4/5] bg-neutral-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute top-4 left-4">
                            <span class="bg-primary text-white text-xs font-bold px-3.5 py-1 rounded-full shadow-md tracking-wider">BEST SELLER</span>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <span class="text-xs font-semibold text-primary uppercase tracking-widest mb-1">{{ $product->category->name }}</span>
                        <a href="{{ route('products.show', $product->slug) }}" class="flex-grow">
                            <h3 class="text-lg font-bold text-gray-800 hover:text-primary transition-colors line-clamp-2 leading-snug">{{ $product->name }}</h3>
                        </a>
                        <div class="flex justify-between items-center mt-6 pt-4 border-t border-neutral-50">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-400">Harga</span>
                                <span class="text-xl font-extrabold text-accent">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                            <form action="{{ route('cart.add') }}" method="POST" data-ajax-cart="true">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="bg-gray-100 hover:bg-primary text-gray-600 hover:text-white p-3.5 rounded-2xl transition-all duration-300 shadow-sm hover:shadow flex items-center justify-center hover:scale-105" title="Tambah ke Keranjang">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-12">
                <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 bg-neutral-100 hover:bg-primary text-gray-700 hover:text-white font-bold py-3.5 px-8 rounded-2xl transition-all duration-300 shadow-sm hover:-translate-y-0.5">
                    Lihat Semua Produk
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- New Arrival Section -->
    <section class="py-20 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-accent">Koleksi Terbaru</h2>
                <p class="text-gray-500 mt-2">Dapatkan trend gaya berpakaian terupdate minggu ini</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($newArrivals as $product)
                <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-500 hover:-translate-y-1.5 flex flex-col h-full">
                    <div class="relative overflow-hidden aspect-[4/5] bg-neutral-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute top-4 left-4">
                            <span class="bg-accent text-white text-xs font-bold px-3.5 py-1 rounded-full shadow-md tracking-wider">NEW ARRIVAL</span>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <span class="text-xs font-semibold text-primary uppercase tracking-widest mb-1">{{ $product->category->name }}</span>
                        <a href="{{ route('products.show', $product->slug) }}" class="flex-grow">
                            <h3 class="text-lg font-bold text-gray-800 hover:text-primary transition-colors line-clamp-2 leading-snug">{{ $product->name }}</h3>
                        </a>
                        <div class="flex justify-between items-center mt-6 pt-4 border-t border-neutral-50">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-400">Harga</span>
                                <span class="text-xl font-extrabold text-accent">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                            <form action="{{ route('cart.add') }}" method="POST" data-ajax-cart="true">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <button type="submit" class="bg-gray-100 hover:bg-primary text-gray-600 hover:text-white p-3.5 rounded-2xl transition-all duration-300 shadow-sm hover:shadow flex items-center justify-center hover:scale-105" title="Tambah ke Keranjang">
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

@section('scripts')
<script>
    // Live countdown timer for the promo banner
    function startPromoCountdown() {
        const hoursTimer = document.getElementById('hours-timer');
        const minutesTimer = document.getElementById('minutes-timer');
        const secondsTimer = document.getElementById('seconds-timer');

        if (!hoursTimer || !minutesTimer || !secondsTimer) return;

        function updateTimer() {
            const now = new Date();
            const endOfDay = new Date();
            endOfDay.setHours(23, 59, 59, 999);

            let diff = endOfDay - now;
            if (diff <= 0) {
                endOfDay.setDate(endOfDay.getDate() + 1);
                diff = endOfDay - now;
            }

            const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
            const minutes = Math.floor((diff / (1000 * 60)) % 60);
            const seconds = Math.floor((diff / 1000) % 60);

            hoursTimer.textContent = String(hours).padStart(2, '0');
            minutesTimer.textContent = String(minutes).padStart(2, '0');
            secondsTimer.textContent = String(seconds).padStart(2, '0');
        }

        updateTimer();
        setInterval(updateTimer, 1000);
    }
    
    document.addEventListener('DOMContentLoaded', startPromoCountdown);
</script>
@endsection
