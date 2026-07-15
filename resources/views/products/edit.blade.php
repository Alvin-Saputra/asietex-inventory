@extends('layouts.app')

@section('header_title', 'Tambah Produk Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800">Form Products</h2>
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition flex items-center">
            <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('products.update', $product) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Product <span class="text-rose-500">*</span></label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name', $product->name) }}"
                    class="w-full px-3 py-2 border @error('name') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                    placeholder="Masukkan nama produk (contoh: Kain Katun Premium, Kancing)"
                    required
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-1">Kategori Barang <span class="text-rose-500">*</span></label>
                <select 
                    name="category_id" 
                    id="category_id" 
                    class="w-full px-3 py-2 border @error('category_id') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                    required
                >
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="supplier_id" class="block text-sm font-semibold text-gray-700 mb-1">Supplier <span class="text-rose-500">*</span></label>
                <select 
                    name="supplier_id" 
                    id="supplier_id" 
                    class="w-full px-3 py-2 border @error('supplier_id') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                    required
                >
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                            {{ $supplier->name }}
                        </option>
                    @endforeach
                </select>
                @error('supplier_id')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="stock" class="block text-sm font-semibold text-gray-700 mb-1">Stock Awal <span class="text-rose-500">*</span></label>
                    <input 
                        type="number" 
                        name="stock" 
                        id="stock" 
                        min="0"
                        value="{{ old('stock', $product->stock??0) }}"
                        class="w-full px-3 py-2 border @error('stock') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                        placeholder="Masukkan jumlah stock (contoh: 50)"
                        required
                >
                    @error('stock')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">Harga (Price) <span class="text-rose-500">*</span></label>
                    <input 
                        type="number" 
                        name="price" 
                        id="price" 
                        min="0"
                        step="0.01"
                        value="{{ old('price', $product->price) }}"
                        class="w-full px-3 py-2 border @error('price') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                        placeholder="Masukkan nominal harga (contoh: 150000)"
                        required
                    >
                    @error('price')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-100">
                  <x-button type="button" variant="secondary">
                <a href="{{ route('products.index') }}" class="text-gray-700 text-sm font-medium rounded-lg transition">
                    Batal
                </a>
                  </x-button>
                <x-button type="submit" class="px-4 py-2 text-white text-sm font-medium rounded-lg shadow-sm transition">
                    Simpan Data
                </x-button>
            </div>
        </form>
    </div>
</div>
@endsection