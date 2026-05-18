<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'StoreMee - Toko Pakaian Pria')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: '#EEEEEE',
                        primary: '#6FCF97',
                        secondary: '#2FA084',
                        accent: '#1F6F5F',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-background text-gray-800 font-sans flex flex-col min-h-screen antialiased selection:bg-primary selection:text-white">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="font-bold text-2xl tracking-tight text-accent">StoreMee</span>
                    </a>
                </div>
                <div class="hidden sm:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-primary font-medium transition-colors">Beranda</a>
                    <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-primary font-medium transition-colors">Produk</a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-primary transition-colors relative group">
                        <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span id="cart-badge-container">
                            @php $cartCount = session('cart') ? count(session('cart')) : 0; @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-2 -right-2 bg-secondary text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center animate-bounce">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Premium Footer -->
    <footer class="bg-accent text-white mt-20 border-t border-accent/20">
        <!-- Main Footer Links -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <!-- Column 1: Brand Info -->
                <div class="space-y-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        <span class="font-bold text-2xl tracking-tight text-white">StoreMee</span>
                    </a>
                    <p class="text-neutral-300 text-sm leading-relaxed">
                        StoreMee adalah destinasi fesyen pria premium terbaik yang dirancang untuk menunjang gaya modern, karismatik, dan berkelas Anda setiap hari.
                    </p>
                    <!-- Social Media Links -->
                    <div class="flex items-center gap-3.5 pt-2">
                        <a href="#" class="h-9 w-9 rounded-xl bg-white/10 hover:bg-primary text-neutral-200 hover:text-white flex items-center justify-center transition-all duration-300 hover:-translate-y-1" title="Instagram">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </a>
                        <a href="#" class="h-9 w-9 rounded-xl bg-white/10 hover:bg-primary text-neutral-200 hover:text-white flex items-center justify-center transition-all duration-300 hover:-translate-y-1" title="Facebook">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path></svg>
                        </a>
                        <a href="#" class="h-9 w-9 rounded-xl bg-white/10 hover:bg-primary text-neutral-200 hover:text-white flex items-center justify-center transition-all duration-300 hover:-translate-y-1" title="TikTok">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.03 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.57-1.01V14c-.05 2.52-.92 5.07-2.76 6.84-1.92 1.89-4.71 2.7-7.39 2.2-2.73-.48-5.21-2.22-6.53-4.72-1.39-2.58-1.47-5.87-.24-8.52 1.19-2.61 3.73-4.57 6.6-4.99v4.13c-1.41.22-2.77 1.05-3.52 2.29-.82 1.34-.84 3.12-.04 4.5.79 1.41 2.37 2.33 3.99 2.27 1.64-.02 3.19-.94 3.86-2.45.54-1.18.57-2.54.55-3.83V.02z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Column 2: Quick Shop -->
                <div class="space-y-4">
                    <h4 class="text-sm font-extrabold uppercase tracking-widest text-primary">Kategori Pilihan</h4>
                    <ul class="space-y-2.5 text-sm text-neutral-300">
                        <li><a href="{{ route('products.index', ['category' => 'kaos']) }}" class="hover:text-primary transition-colors flex items-center gap-1.5">👕 Kaos Pria</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'kemeja']) }}" class="hover:text-primary transition-colors flex items-center gap-1.5">👔 Kemeja Kasual</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'celana']) }}" class="hover:text-primary transition-colors flex items-center gap-1.5">👖 Celana Panjang & Pendek</a></li>
                        <li><a href="{{ route('products.index', ['category' => 'jaket']) }}" class="hover:text-primary transition-colors flex items-center gap-1.5">🧥 Jaket & Outerwear</a></li>
                    </ul>
                </div>

                <!-- Column 3: Help & Info -->
                <div class="space-y-4">
                    <h4 class="text-sm font-extrabold uppercase tracking-widest text-primary">Layanan Pelanggan</h4>
                    <ul class="space-y-2.5 text-sm text-neutral-300">
                        <li><a href="https://wa.me/6281234567890" target="_blank" class="hover:text-primary transition-colors flex items-center gap-1.5">💬 Hubungi Kami (WA)</a></li>
                        <li><a href="{{ route('cart.index') }}" class="hover:text-primary transition-colors flex items-center gap-1.5">🛒 Cek Keranjang Belanja</a></li>
                        <li><a href="{{ route('products.index') }}" class="hover:text-primary transition-colors flex items-center gap-1.5">⚡ Info Promo Gratis Ongkir</a></li>
                        <li><a href="{{ route('admin.login') }}" target="_blank" class="hover:text-primary transition-colors flex items-center gap-1.5">🔑 Halaman Login Admin</a></li>
                    </ul>
                </div>

                <!-- Column 4: Contact Info -->
                <div class="space-y-4">
                    <h4 class="text-sm font-extrabold uppercase tracking-widest text-primary">Informasi Toko</h4>
                    <ul class="space-y-3 text-sm text-neutral-300">
                        <li class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-primary flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>Surakarta, Jawa Tengah, Indonesia</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>support@storemee.com</span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 text-primary flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Setiap Hari: 09:00 - 21:00 WIB</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Copyright Area -->
        <div class="border-t border-white/10 bg-black/10 py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs text-neutral-400">
                <div>
                    &copy; {{ date('Y') }} <strong>StoreMee</strong>. All rights reserved. Dirancang dengan cinta untuk pakaian pria.
                </div>
                
                <!-- Payment Partners / Trust Elements -->
                <div class="flex items-center gap-3">
                    <span class="px-2 py-1 bg-white/5 border border-white/10 rounded font-bold uppercase tracking-wider text-[9px] text-neutral-300">QRIS</span>
                    <span class="px-2 py-1 bg-white/5 border border-white/10 rounded font-bold uppercase tracking-wider text-[9px] text-neutral-300">Transfer Bank</span>
                    <span class="px-2 py-1 bg-white/5 border border-white/10 rounded font-bold uppercase tracking-wider text-[9px] text-neutral-300">WhatsApp Checkout</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Fixed WhatsApp Button -->
    <a href="https://wa.me/6281234567890" target="_blank" class="fixed bottom-6 right-6 bg-[#25D366] text-white p-4 rounded-full shadow-lg hover:shadow-xl hover:bg-[#128C7E] hover:-translate-y-1 transition-all duration-300 z-50 group flex items-center justify-center">
        <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51a12.8 12.8 0 0 0-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
        </svg>
    </a>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed bottom-6 left-6 z-[999] flex flex-col gap-3 max-w-sm w-full pointer-events-none"></div>

    <script>
        // Global Add to Cart AJAX handler
        document.addEventListener('submit', async function(e) {
            const form = e.target;
            if (form.getAttribute('data-ajax-cart') === 'true') {
                e.preventDefault();
                
                const button = form.querySelector('button[type="submit"]');
                if (button) {
                    button.disabled = true;
                    // Add subtle loading state inside the icon if present
                    button.classList.add('opacity-50', 'scale-90');
                }

                try {
                    const formData = new FormData(form);
                    const response = await fetch(form.action, {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    if (response.ok) {
                        const data = await response.json();
                        if (data.success) {
                            // Update badge
                            const container = document.getElementById('cart-badge-container');
                            if (container) {
                                container.innerHTML = `
                                    <span class="absolute -top-2 -right-2 bg-secondary text-white text-xs font-bold rounded-full h-5 w-5 flex items-center justify-center animate-bounce">
                                        ${data.cartCount}
                                    </span>
                                `;
                            }
                            // Show premium toast
                            showPremiumToast(data.message, 'success');
                        }
                    } else {
                        showPremiumToast('Gagal menambahkan produk ke keranjang.', 'error');
                    }
                } catch (error) {
                    console.error(error);
                    showPremiumToast('Koneksi internet bermasalah.', 'error');
                } finally {
                    if (button) {
                        button.disabled = false;
                        button.classList.remove('opacity-50', 'scale-90');
                    }
                }
            }
        });

        function showPremiumToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = `flex items-center p-4 text-gray-800 bg-white rounded-2xl shadow-xl border-l-4 ${type === 'success' ? 'border-primary' : 'border-red-500'} pointer-events-auto transition-all duration-500 transform translate-y-10 opacity-0 max-w-sm w-full`;
            
            const iconBg = type === 'success' ? 'bg-primary' : 'bg-red-500';
            const icon = type === 'success' 
                ? `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>`
                : `<svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>`;

            toast.innerHTML = `
                <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-white ${iconBg} rounded-lg shadow-sm">
                    ${icon}
                </div>
                <div class="ml-3 text-sm font-semibold">${message}</div>
                <button type="button" onclick="this.parentElement.remove()" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg p-1.5 inline-flex h-8 w-8"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg></button>
            `;

            container.appendChild(toast);

            // Trigger animation
            setTimeout(() => {
                toast.classList.remove('translate-y-10', 'opacity-0');
            }, 50);

            // Auto remove
            setTimeout(() => {
                toast.classList.add('translate-y-10', 'opacity-0');
                setTimeout(() => toast.remove(), 500);
            }, 4000);
        }
    </script>
</body>
</html>
