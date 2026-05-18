@extends('layouts.app')

@section('title', 'Keranjang Belanja - StoreMee')

@section('content')
<div class="bg-white py-12 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-accent mb-8">Keranjang Belanja</h1>

        @if(session('error'))
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-500" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-red-700 font-medium">
                            {{ session('error') }}
                        </p>
                    </div>
                </div>
            </div>
        @endif
        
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

        @if(count($cart) > 0)
        <div class="lg:grid lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <ul role="list" class="divide-y divide-gray-200">
                        @php $total = 0 @endphp
                        @foreach($cart as $id => $details)
                            @php $total += $details['price'] * $details['quantity'] @endphp
                            <li class="flex py-6 px-6 sm:px-8 hover:bg-gray-50 transition-colors">
                                <div class="h-24 w-24 flex-shrink-0 overflow-hidden rounded-md border border-gray-200">
                                    <img src="{{ $details['image'] }}" alt="{{ $details['name'] }}" class="h-full w-full object-cover object-center">
                                </div>

                                <div class="ml-4 flex flex-1 flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between text-base font-medium text-gray-900 mb-1">
                                            <h3>
                                                <a href="#">{{ $details['name'] }}</a>
                                            </h3>
                                            <p class="ml-4 text-accent font-bold">Rp {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}</p>
                                        </div>
                                        <p class="text-sm text-gray-500">Harga Satuan: Rp {{ number_format($details['price'], 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex flex-1 items-end justify-between text-sm">
                                        
                                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <label for="quantity-{{ $id }}" class="text-gray-500 hidden sm:block">Qty</label>
                                            <div class="flex items-center border border-gray-300 rounded overflow-hidden">
                                                <input type="number" id="quantity-{{ $id }}" name="quantity" value="{{ $details['quantity'] }}" min="1" class="w-16 text-center border-0 focus:ring-0 py-1" onchange="this.form.submit()">
                                            </div>
                                        </form>

                                        <form action="{{ route('cart.remove') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="font-medium text-red-500 hover:text-red-700 flex items-center gap-1 transition-colors">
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

            <!-- Ringkasan Belanja -->
            <div class="lg:col-span-4 mt-8 lg:mt-0">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8 sticky top-24">
                    <h2 class="text-lg font-bold text-gray-900 mb-6">Ringkasan Belanja</h2>
                    
                    <div class="flow-root">
                        <dl class="-my-4 text-sm divide-y divide-gray-200">
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-gray-600">Subtotal</dt>
                                <dd class="font-medium text-gray-900">Rp {{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-gray-600">Diskon</dt>
                                <dd class="font-medium text-primary">-</dd>
                            </div>
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-gray-600">Ongkos Kirim</dt>
                                <dd class="font-medium text-gray-900">
                                    @if($total > 200000)
                                        <span class="text-primary font-bold">Gratis</span>
                                    @else
                                        Dihitung saat checkout
                                    @endif
                                </dd>
                            </div>
                            <div class="py-4 flex items-center justify-between">
                                <dt class="text-lg font-bold text-gray-900">Total Harga</dt>
                                <dd class="text-2xl font-bold text-accent tracking-tight">Rp {{ number_format($total, 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-8">
                        <form action="{{ route('checkout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full bg-primary hover:bg-secondary text-white font-bold py-4 px-4 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 flex justify-center items-center gap-2 text-lg hover:-translate-y-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                                Checkout via WhatsApp
                            </button>
                        </form>
                    </div>
                    
                    <div class="mt-6 text-center text-sm text-gray-500">
                        <p>
                            atau
                            <a href="{{ route('products.index') }}" class="font-medium text-primary hover:text-secondary">
                                Lanjut Belanja
                                <span aria-hidden="true"> &rarr;</span>
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="text-center py-20 bg-white rounded-2xl shadow-sm border border-gray-100">
            <svg class="mx-auto h-24 w-24 text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Keranjang Belanja Kosong</h2>
            <p class="text-gray-500 mb-8 max-w-md mx-auto">Sepertinya Anda belum menambahkan produk apapun ke keranjang. Yuk temukan produk menarik untuk Anda!</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-primary hover:bg-secondary transition-colors duration-300">
                Mulai Belanja
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
