@extends('layouts.app')

@section('title', 'Produk - StoreMee')

@section('content')
<div class="bg-[#F8FAFC] py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header -->
        <div class="mb-10 text-center md:text-left">
            <h1 class="text-4xl font-extrabold text-accent tracking-tight">Koleksi Pakaian Pria</h1>
            <p class="text-gray-500 mt-2 text-lg">Temukan produk berkualitas premium untuk menunjang gaya kasual maupun formal Anda</p>
        </div>

        <!-- Premium Filter & Search Bar -->
        <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 mb-8 flex flex-col lg:flex-row gap-4 items-center justify-between">
            <!-- Search Input -->
            <div class="relative w-full lg:max-w-md">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
                <input type="text" id="search-input" placeholder="Cari kaos, kemeja, jaket..." class="block w-full pl-11 pr-4 py-3 border border-gray-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm bg-neutral-50 focus:bg-white transition-all">
            </div>

            <!-- Select Filters & Sorter -->
            <div class="flex flex-wrap gap-3 w-full lg:w-auto justify-end">
                <!-- Category Select (Submits via form for backend paginated category support, or client-side if needed. We keep backend routing for initial page load, and client-side dynamic search) -->
                <form action="{{ route('products.index') }}" method="GET" class="inline-block">
                    <select name="category" onchange="this.form.submit()" class="block w-full px-4 py-3 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm rounded-2xl bg-white shadow-sm cursor-pointer min-w-[150px]">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ $selectedCategory == $cat->slug ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <!-- Filter by Price Dropdown (Client-Side) -->
                <select id="price-filter" class="block px-4 py-3 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm rounded-2xl bg-white shadow-sm cursor-pointer min-w-[150px]">
                    <option value="all">Semua Harga</option>
                    <option value="under-100">Di bawah Rp100.000</option>
                    <option value="100-200">Rp100.000 - Rp200.000</option>
                    <option value="over-200">Di atas Rp200.000</option>
                </select>

                <!-- Sort By Dropdown (Client-Side) -->
                <select id="sort-filter" class="block px-4 py-3 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary text-sm rounded-2xl bg-white shadow-sm cursor-pointer min-w-[150px]">
                    <option value="default">Urutan Terpopuler</option>
                    <option value="price-asc">Harga: Termurah</option>
                    <option value="price-desc">Harga: Termahal</option>
                    <option value="name-asc">Nama: A - Z</option>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div id="products-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @forelse($products as $product)
            <div class="product-card bg-white rounded-3xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-500 hover:-translate-y-1.5 flex flex-col h-full"
                 data-id="{{ $product->id }}"
                 data-name="{{ strtolower($product->name) }}"
                 data-price="{{ $product->price }}"
                 data-category="{{ $product->category->slug }}"
                 data-desc="{{ $product->description }}"
                 data-image="{{ $product->image_url }}">
                 
                <!-- Image Wrapper -->
                <div class="relative overflow-hidden aspect-[4/5] bg-neutral-100 flex-shrink-0">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                    
                    <!-- Badges -->
                    <div class="absolute top-4 left-4 flex flex-col gap-2">
                        @if($product->is_best_seller)
                            <span class="bg-primary text-white text-xs font-bold px-3.5 py-1 rounded-full shadow-md tracking-wider">BEST SELLER</span>
                        @endif
                        @if($product->is_new_arrival)
                            <span class="bg-accent text-white text-xs font-bold px-3.5 py-1 rounded-full shadow-md tracking-wider">NEW</span>
                        @endif
                    </div>

                    <!-- Quick View Overlay Button -->
                    <div class="absolute inset-0 bg-black/30 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center gap-2">
                        <button onclick="openQuickView({{ $product->id }})" class="bg-white hover:bg-primary text-gray-800 hover:text-white px-5 py-2.5 rounded-full text-xs font-bold shadow-lg transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            Detail Cepat
                        </button>
                    </div>
                </div>

                <!-- Info -->
                <div class="p-6 flex flex-col flex-grow">
                    <span class="text-xs font-semibold text-primary uppercase tracking-widest mb-1">{{ $product->category->name }}</span>
                    <a href="{{ route('products.show', $product->slug) }}" class="flex-grow">
                        <h3 class="text-lg font-bold text-gray-800 hover:text-primary transition-colors line-clamp-2 leading-snug">{{ $product->name }}</h3>
                    </a>
                    
                    <div class="flex justify-between items-center mt-6 pt-4 border-t border-neutral-50 flex-shrink-0">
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
            @empty
            <div class="col-span-full py-20 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <h3 class="text-lg font-medium text-gray-900">Tidak ada produk</h3>
                <p class="text-gray-500 mt-1">Belum ada produk yang tersedia di kategori ini.</p>
            </div>
            @endforelse
        </div>

        <!-- Custom No-Results Message (JavaScript Only) -->
        <div id="no-results" class="hidden text-center py-20">
            <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <h3 class="text-lg font-bold text-gray-800">Produk tidak ditemukan</h3>
            <p class="text-gray-500 mt-1">Maaf, kata kunci atau range harga tersebut tidak cocok dengan produk kami.</p>
        </div>

        <div class="mt-12 flex justify-center">
            {{ $products->links() }}
        </div>
    </div>
</div>

<!-- Beautiful Glassmorphism Quick View Modal -->
<div id="quick-view-modal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
    <div class="bg-white w-full max-w-3xl rounded-3xl shadow-2xl overflow-hidden relative max-h-[90vh] flex flex-col md:flex-row transform scale-95 transition-transform duration-300 animate-fade-in">
        <!-- Close Button -->
        <button onclick="closeQuickView()" class="absolute top-4 right-4 bg-white/80 hover:bg-white text-gray-700 hover:text-black p-2 rounded-full shadow z-10 focus:outline-none">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>

        <!-- Product Image (Left) -->
        <div class="w-full md:w-1/2 aspect-square md:aspect-auto md:h-full bg-neutral-100">
            <img id="qv-image" src="" alt="" class="w-full h-full object-cover">
        </div>

        <!-- Product Info (Right) -->
        <div class="w-full md:w-1/2 p-8 flex flex-col justify-between overflow-y-auto max-h-[45vh] md:max-h-none">
            <div class="space-y-4">
                <span class="text-xs font-semibold text-primary uppercase tracking-widest block">Katalog Pria</span>
                <h3 id="qv-name" class="text-2xl font-extrabold text-accent leading-tight"></h3>
                <span id="qv-price" class="text-3xl font-extrabold text-secondary block"></span>
                <hr class="border-neutral-100">
                <p id="qv-desc" class="text-gray-500 text-sm leading-relaxed"></p>
            </div>

            <div class="mt-8">
                <!-- Add to Cart in modal -->
                <form id="qv-form" action="{{ route('cart.add') }}" method="POST" data-ajax-cart="true" onsubmit="closeQuickView()">
                    @csrf
                    <input type="hidden" name="product_id" id="qv-product-id" value="">
                    
                    <div class="flex items-center gap-3">
                        <div class="flex items-center border border-gray-200 rounded-2xl bg-neutral-50 px-3 py-1">
                            <label for="qv-quantity" class="text-xs text-gray-400 mr-2 uppercase font-semibold">Qty</label>
                            <input type="number" name="quantity" id="qv-quantity" value="1" min="1" class="w-12 text-center bg-transparent font-bold focus:outline-none text-sm text-gray-800">
                        </div>
                        <button type="submit" class="flex-grow bg-primary hover:bg-secondary text-white font-bold py-3.5 px-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5 flex items-center justify-center gap-2 text-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Live Search, Sorting & Price filtering client-side
    const searchInput = document.getElementById('search-input');
    const priceFilter = document.getElementById('price-filter');
    const sortFilter = document.getElementById('sort-filter');
    const productsGrid = document.getElementById('products-grid');
    const noResults = document.getElementById('no-results');
    const productCards = Array.from(document.querySelectorAll('.product-card'));

    function filterAndSortProducts() {
        const query = searchInput.value.toLowerCase().trim();
        const priceVal = priceFilter.value;
        const sortVal = sortFilter.value;

        let visibleCards = productCards.filter(card => {
            const name = card.dataset.name;
            const price = parseFloat(card.dataset.price);

            // Search Filter
            const matchesSearch = name.includes(query);

            // Price Filter
            let matchesPrice = true;
            if (priceVal === 'under-100') {
                matchesPrice = price < 100000;
            } else if (priceVal === '100-200') {
                matchesPrice = price >= 100000 && price <= 200000;
            } else if (priceVal === 'over-200') {
                matchesPrice = price > 200000;
            }

            const visible = matchesSearch && matchesPrice;
            if (visible) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }

            return visible;
        });

        // Sorting Logic
        if (sortVal !== 'default') {
            visibleCards.sort((a, b) => {
                const priceA = parseFloat(a.dataset.price);
                const priceB = parseFloat(b.dataset.price);
                const nameA = a.dataset.name;
                const nameB = b.dataset.name;

                if (sortVal === 'price-asc') return priceA - priceB;
                if (sortVal === 'price-desc') return priceB - priceA;
                if (sortVal === 'name-asc') return nameA.localeCompare(nameB);
                return 0;
            });

            // Re-order in the DOM
            visibleCards.forEach(card => productsGrid.appendChild(card));
        }

        // Show "no results" if empty
        if (visibleCards.length === 0) {
            productsGrid.classList.add('hidden');
            noResults.classList.remove('hidden');
        } else {
            productsGrid.classList.remove('hidden');
            noResults.classList.add('hidden');
        }
    }

    // Attach event listeners for real-time responsiveness
    searchInput.addEventListener('input', filterAndSortProducts);
    priceFilter.addEventListener('change', filterAndSortProducts);
    sortFilter.addEventListener('change', filterAndSortProducts);


    // Quick View Modal Handlers
    const modal = document.getElementById('quick-view-modal');
    const qvImage = document.getElementById('qv-image');
    const qvName = document.getElementById('qv-name');
    const qvPrice = document.getElementById('qv-price');
    const qvDesc = document.getElementById('qv-desc');
    const qvProductId = document.getElementById('qv-product-id');
    const qvQuantity = document.getElementById('qv-quantity');

    function openQuickView(id) {
        const card = productCards.find(c => c.dataset.id == id);
        if (!card) return;

        qvImage.src = card.dataset.image;
        qvName.textContent = card.querySelector('h3').textContent;
        qvPrice.textContent = card.querySelector('.text-xl').textContent;
        qvDesc.textContent = card.dataset.desc;
        qvProductId.value = id;
        qvQuantity.value = 1;

        // Open modal
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.querySelector('div').classList.remove('scale-95');
        }, 50);
    }

    function closeQuickView() {
        modal.classList.add('opacity-0');
        modal.querySelector('div').classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300); // match transition time
    }

    // Close on click outside modal content
    modal.addEventListener('click', function(e) {
        if (e.target === modal) closeQuickView();
    });
</script>
@endsection
