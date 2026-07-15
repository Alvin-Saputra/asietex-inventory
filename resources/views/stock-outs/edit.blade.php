@extends('layouts.app')

@section('header_title', 'Edit Barang Keluar')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800">Form Edit Barang Keluar</h2>
        <a href="{{ route('stock-outs.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition flex items-center">
            <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('stock-outs.update', $stockOut) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
            <div>
                <label for="product_id" class="block text-sm font-semibold text-gray-700 mb-1">Pilih Barang / Produk <span class="text-rose-500">*</span></label>
                <select 
                    name="product_id" 
                    id="product_id" 
                    class="w-full px-3 py-2 border @error('product_id') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                    required
                >
                    <option value="">-- Pilih Barang --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ old('product_id', $stockOut->product_id) == $product->id ? 'selected' : '' }}>
                            {{ $product->name }} (Stok Saat Ini: {{ $product->stock }})
                        </option>
                    @endforeach
                </select>
                @error('product_id')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-1">Jumlah Keluar (Qty) <span class="text-rose-500">*</span></label>
                    <input 
                        type="number" 
                        name="quantity" 
                        id="quantity" 
                        min="1"
                        value="{{ old('quantity', $stockOut->quantity) }}"
                        class="w-full px-3 py-2 border @error('quantity') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                        placeholder="Contoh: 100"
                        required
                    >
                    @error('quantity')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="date" class="block text-sm font-semibold text-gray-700 mb-1">Tanggal Transaksi <span class="text-rose-500">*</span></label>
                    <input 
                        type="date" 
                        name="date" 
                        id="date" 
                        value="{{ old('date', $stockOut->date->format('Y-m-d')) }}"
                        class="w-full px-3 py-2 border @error('date') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                        required
                    >
                    @error('date')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="note" class="block text-sm font-semibold text-gray-700 mb-1">Catatan / Keterangan</label>
                <textarea 
                    name="note" 
                    id="note" 
                    rows="3" 
                    class="w-full px-3 py-2 border @error('note') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                    placeholder="Keluarkan keterangan tambahan jika ada (misal: Restock dari Supplier A, barang retur, dll.)"
                >{{ old('note', $stockOut->note) }}</textarea>
                @error('note')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-100">
                 <x-button type="button" variant="secondary">
                <a href="{{ route('stock-outs.index') }}" class="text-gray-700 text-sm font-medium rounded-lg transition">
                    Batal
                </a>
                 </x-button>
                <x-button type="submit" variant="success" class="px-4 py-2 text-white text-sm font-medium rounded-lg shadow-sm transition">
                    Update Transaksi
                </x-button>
            </div>
        </form>
    </div>
</div>
@endsection