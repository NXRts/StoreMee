@extends('layouts.admin')

@section('title', 'Produk')
@section('page_title', 'Kelola Produk')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-bold text-gray-800">Daftar Produk</h3>
        <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-secondary text-white font-bold py-2.5 px-5 rounded-xl shadow-md hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
            Tambah Produk
        </a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-neutral-50 border-b border-gray-100 text-gray-500 text-sm font-semibold uppercase">
                        <th class="py-4 px-6 w-20">Foto</th>
                        <th class="py-4 px-6">Nama Produk</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6">Harga</th>
                        <th class="py-4 px-6">Tag</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700 text-sm">
                    @forelse($products as $prod)
                    <tr class="hover:bg-neutral-50 transition-colors">
                        <td class="py-4 px-6">
                            <img src="{{ $prod->image_url }}" alt="{{ $prod->name }}" class="w-12 h-12 object-cover rounded-lg shadow-sm border border-gray-100">
                        </td>
                        <td class="py-4 px-6">
                            <div class="font-medium text-gray-900 leading-tight">{{ $prod->name }}</div>
                            <div class="text-xs text-gray-400 mt-0.5 truncate max-w-xs">{{ $prod->slug }}</div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-neutral-100 text-gray-700">
                                {{ $prod->category ? $prod->category->name : 'N/A' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-accent">
                            Rp{{ number_format($prod->price, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 space-y-1">
                            @if($prod->is_best_seller)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Best Seller
                                </span>
                            @endif
                            @if($prod->is_new_arrival)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200 block sm:inline-block">
                                    New Arrival
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('admin.products.edit', $prod->id) }}" class="inline-flex items-center p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <form action="{{ route('admin.products.delete', $prod->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk &quot;{{ $prod->name }}&quot;?')">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center p-2 text-red-600 hover:bg-red-50 rounded-lg transition-all" title="Hapus">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-gray-500">
                            Belum ada produk.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
