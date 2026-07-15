@extends('layouts.app')

@section('header_title', 'Detail Informasi Produk')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800">Spesifikasi Produk</h2>
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition flex items-center">
            <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="p-6 bg-slate-900 text-white flex justify-between items-center">
            <div>
                <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Nama Produk</p>
                <h3 class="text-2xl font-bold mt-0.5">{{ $product->name }}</h3>
            </div>
            <div>
                @if($product->stock <= 5)
                    <span class="px-3 py-1 bg-rose-500 text-white text-xs font-bold rounded-full shadow-sm animate-pulse">
                        Stok Menipis
                    </span>
                @else
                    <span class="px-3 py-1 bg-emerald-500 text-white text-xs font-bold rounded-full shadow-sm">
                        Stok Aman
                    </span>
                @endif
            </div>
        </div>

        <div class="p-6 border-b border-gray-100 bg-gray-50/50 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">Kategori Barang</p>
                <p class="text-base font-semibold text-gray-800 mt-1">
                    {{ $product->categoryRelations->name ?? 'Tidak Ada Kategori' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">Supplier Utama</p>
                <p class="text-base font-semibold text-gray-800 mt-1">
                    {{ $product->supplierRelations->name ?? 'Tidak Ada Supplier' }}
                </p>
            </div>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">Jumlah Stok Fisik Gudang</p>
                <p class="text-3xl font-black text-gray-800 mt-1">
                    {{ number_format($product->stock) }} <span class="text-sm font-medium text-gray-500 font-sans">Unit</span>
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">Harga Per Unit</p>
                <p class="text-3xl font-black text-blue-600 mt-1">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
             <x-button type="button" variant="warning">
            <a href="{{ route('products.edit', $product->id) }}" class="inline-flex items-center text-amber-700 text-sm font-medium rounded-lg transition">
                Ubah Spesifikasi
            </a>
             </x-button>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                @csrf
                @method('DELETE')
                <x-button type="submit" variant="danger"
                class="inline-flex items-center px-4 py-2  text-rose-700 border border-rose-200 text-sm font-medium rounded-lg shadow-sm transition">
                    Hapus Barang
                </x-button>
            </form>
        </div>
    </div>
</div>
@endsection