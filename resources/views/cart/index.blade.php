@extends('layouts.app')

@section('title', 'Keranjang Belanja - StoreMee')

@section('content')
<div class="bg-[#F8FAFC] py-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-10">
            <h1 class="text-3xl font-extrabold text-accent">Keranjang Belanja Anda</h1>
            <p class="text-gray-500 mt-2">Periksa pakaian pilihan Anda dan lakukan checkout cepat via WhatsApp</p>
        </div>

        @if(session('error'))
            <div class="mb-8 bg-red-50 border-l-4 border-red-500 p-4 rounded-2xl shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700 font-medium">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif
        
        @if(session('success'))
            <div class="mb-8 bg-green-50 border-l-4 border-primary p-4 rounded-2xl shadow-sm animate-fade-in">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-primary" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(count($cart) > 0)
        <div class="lg:grid lg:grid-cols-12 lg:gap-12 items-start">
            <!-- Cart Items -->
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden p-6 md:p-8">
                    <ul role="list" class="divide-y divide-neutral-100">
                        @php $total = 0 @endphp
                        @foreach($cart as $id => $details)
                            @php $total += $details['price'] * $details['quantity'] @endphp
                            <li class="flex py-6 first:pt-0 last:pb-0 hover:bg-neutral-50/50 transition-colors rounded-2xl p-4 -mx-4">
                                <!-- Image -->
                                <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-2xl border border-neutral-100 bg-neutral-50">
                                    <img src="{{ $details['image'] }}" alt="{{ $details['name'] }}" class="h-full w-full object-cover object-center">
                                </div>

                                <!-- Info -->
                                <div class="ml-6 flex flex-1 flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between text-base font-bold text-gray-900 mb-1">
                                            <h3 class="text-accent leading-tight hover:text-primary transition-colors">{{ $details['name'] }}</h3>
                                            <p class="ml-4 text-secondary font-black">Rp{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                                        </div>
                                        <p class="text-xs text-gray-400">Harga Satuan: Rp{{ number_format($details['price'], 0, ',', '.') }}</p>
                                    </div>
                                    
                                    <div class="flex items-center justify-between mt-6 text-sm">
                                        <!-- Interactive Quantity Input -->
                                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            
                                            <div class="flex items-center border border-gray-200 rounded-xl bg-neutral-50 px-2 py-0.5">
                                                <button type="button" class="w-8 h-8 flex items-center justify-center bg-transparent text-gray-500 hover:text-black font-extrabold text-sm" onclick="const qy = document.getElementById('qty-{{ $id }}'); qy.value = Math.max(1, parseInt(qy.value) - 1); qy.form.submit()">-</button>
                                                <input type="number" id="qty-{{ $id }}" name="quantity" value="{{ $details['quantity'] }}" min="1" class="w-10 text-center bg-transparent border-0 focus:ring-0 text-gray-800 font-extrabold text-xs" onchange="this.form.submit()">
                                                <button type="button" class="w-8 h-8 flex items-center justify-center bg-transparent text-gray-500 hover:text-black font-extrabold text-sm" onclick="const qy = document.getElementById('qty-{{ $id }}'); qy.value = parseInt(qy.value) + 1; qy.form.submit()">+</button>
                                            </div>
                                        </form>

                                        <!-- Remove Item Button -->
                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="font-bold text-red-500 hover:text-red-700 flex items-center gap-1.5 transition-colors text-xs uppercase tracking-wider bg-red-50/50 hover:bg-red-50 px-3.5 py-2 rounded-xl">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Checkout Box -->
            <div class="lg:col-span-4 mt-8 lg:mt-0">
                <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sticky top-24">
                    <h2 class="text-lg font-extrabold text-accent mb-6">Ringkasan Belanja</h2>
                    
                    <div class="flow-root">
                        <dl class="divide-y divide-neutral-100 text-sm -my-2">
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-gray-500">Subtotal</dt>
                                <dd class="font-bold text-gray-900">Rp{{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                            
                            <!-- Promo Banner Info Gratis Ongkir Indicator -->
                            <div class="py-4 flex flex-col gap-2">
                                <div class="flex items-center justify-between">
                                    <dt class="text-gray-500">Ongkos Kirim</dt>
                                    <dd class="font-extrabold text-gray-900">
                                        @if($total >= 200000)
                                            <span class="text-primary font-bold">Gratis Ongkir</span>
                                        @else
                                            <span class="text-xs text-gray-400 font-medium">Beli Rp{{ number_format(200000 - $total, 0, ',', '.') }} lagi untuk Gratis Ongkir</span>
                                        @endif
                                    </dd>
                                </div>
                                <!-- Progress bar to free shipping -->
                                <div class="w-full bg-neutral-100 h-2 rounded-full overflow-hidden mt-1">
                                    <div class="bg-primary h-full rounded-full transition-all duration-500" style="width: {{ min(100, ($total / 200000) * 100) }}%"></div>
                                </div>
                            </div>
                            
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-lg font-bold text-accent">Total Harga</dt>
                                <dd class="text-2xl font-black text-secondary tracking-tight">Rp{{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-8">
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-primary hover:bg-secondary text-white font-bold py-4 px-6 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 flex justify-center items-center gap-2 text-sm hover:-translate-y-0.5">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946C.06 5.338 5.399 0 12.007 0c3.2 0 6.2 1.246 8.46 3.51 2.261 2.264 3.504 5.272 3.501 8.484-.007 6.554-5.344 11.892-11.954 11.892-2.004 0-3.973-.505-5.724-1.467L0 24zm6.59-4.846c1.6.95 3.188 1.449 4.825 1.451 5.436 0 9.86-4.37 9.864-9.799.002-2.63-1.023-5.101-2.885-6.97C16.59 1.967 14.114.945 11.5.945c-5.437 0-9.863 4.373-9.867 9.801-.002 2.128.561 4.2 1.63 6.037L2.24 21.09l4.407-1.144z"/></svg>
                                Checkout via WhatsApp
                            </button>
                        </form>
                    </div>
                    
                    <div class="mt-6 text-center text-sm text-gray-500">
                        <p>
                            atau
                            <a href="{{ route('products.index') }}" class="font-bold text-primary hover:text-secondary hover:underline transition-all">
                                Lanjut Belanja &rarr;
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-24 bg-white rounded-3xl shadow-sm border border-gray-100 max-w-3xl mx-auto px-6">
            <div class="mx-auto h-20 w-20 flex items-center justify-center rounded-full bg-emerald-50 text-primary mb-6 shadow-inner">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
            </div>
            <h2 class="text-2xl font-extrabold text-accent mb-2">Keranjang Belanja Kosong</h2>
            <p class="text-gray-500 mb-8 max-w-md mx-auto leading-relaxed">Sepertinya Anda belum menambahkan pakaian keren apapun ke keranjang Anda. Yuk belanja koleksi terbaik hari ini!</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-sm font-bold text-white bg-primary hover:bg-secondary rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-0.5">
                Mulai Belanja Sekarang
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
