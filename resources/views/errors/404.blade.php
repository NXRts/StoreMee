@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan - StoreMee')

@section('content')
<div class="bg-white min-h-[70vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full text-center space-y-8 animate-fade-in">
        <div>
            <h1 class="text-9xl font-extrabold text-primary opacity-20">404</h1>
            <h2 class="mt-6 text-3xl font-extrabold text-accent">Waduh! Halaman Hilang</h2>
            <p class="mt-4 text-lg text-gray-500">
                Sepertinya Anda tersesat. Halaman yang Anda cari tidak dapat ditemukan atau telah dipindahkan.
            </p>
        </div>
        
        <div class="mt-8 flex justify-center gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg shadow-sm text-white bg-primary hover:bg-secondary transition-colors duration-300">
                Kembali ke Beranda
            </a>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 border border-gray-300 text-base font-medium rounded-lg shadow-sm text-gray-700 bg-white hover:bg-gray-50 transition-colors duration-300">
                Lihat Produk
            </a>
        </div>
    </div>
</div>
@endsection
