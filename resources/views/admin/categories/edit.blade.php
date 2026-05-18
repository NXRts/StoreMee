@extends('layouts.admin')

@section('title', 'Edit Kategori')
@section('page_title', 'Edit Kategori')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
    <h3 class="text-lg font-bold text-gray-800 mb-6">Ubah Kategori</h3>
    
    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" class="space-y-6">
        @csrf
        
        <div>
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori</label>
            <input type="text" name="name" id="name" required value="{{ old('name', $category->name) }}" placeholder="Contoh: Jaket Kulit" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-primary focus:border-primary sm:text-sm">
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center justify-center px-5 py-3 border border-gray-300 text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-neutral-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center justify-center px-5 py-3 border border-transparent text-sm font-bold rounded-xl text-white bg-primary hover:bg-secondary focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary shadow-md hover:shadow-lg transition-all">
                Perbarui Kategori
            </button>
        </div>
    </form>
</div>
@endsection
