@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Ringkasan Statistik')

@section('content')
<div class="space-y-8">
    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Produk</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $totalProducts }}</h3>
            </div>
            <div class="p-3 bg-green-50 text-primary rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Kategori</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $totalCategories }}</h3>
            </div>
            <div class="p-3 bg-blue-50 text-blue-500 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Best Seller</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $totalBestSeller }}</h3>
            </div>
            <div class="p-3 bg-amber-50 text-amber-500 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.246.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.572-.38-1.81.588-1.81h4.906a1 1 0 00.95-.69l1.519-4.674z"></path></svg>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">New Arrival</p>
                <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $totalNewArrival }}</h3>
            </div>
            <div class="p-3 bg-purple-50 text-purple-500 rounded-xl">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Product counts per category -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 max-w-2xl">
        <h4 class="text-lg font-bold text-gray-800 mb-6">Total Produk Per Kategori</h4>
        <div class="space-y-4">
            @foreach($productsPerCategory as $catStat)
            <div>
                <div class="flex justify-between text-sm font-medium text-gray-600 mb-1">
                    <span>{{ $catStat['name'] }}</span>
                    <span>{{ $catStat['count'] }} produk</span>
                </div>
                <div class="w-full bg-neutral-100 h-3 rounded-full overflow-hidden">
                    @php
                        $percentage = $totalProducts > 0 ? ($catStat['count'] / $totalProducts) * 100 : 0;
                    @endphp
                    <div class="bg-primary h-full rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
