@extends('layouts.app')

@section('header_title', 'Detail Informasi Supplier')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">Detail Kategori</h2>
            <a href="{{ route('products.index') }}"
                class="text-sm font-medium text-gray-600 hover:text-gray-900 transition flex items-center">
                <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Kembali ke Daftar
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-6 bg-slate-900 text-white flex justify-between items-center">
                <div>
                    <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Nama</p>
                    <h3 class="text-2xl font-bold mt-0.5">{{ $supplier->name }}</h3>
                </div>
               

            </div>


            <div class="p-6 border-b border-gray-100 bg-gray-50/50 grid grid-cols-1 sm:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Nomor Telepon</p>
                    <p class="text-l mt-0.5">{{ $supplier->phone }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold tracking-wider text-slate-400 uppercase">Alamat</p>
                    <p class="text-l mt-0.5">{{ $supplier->address }}</p>
                </div>
            </div>


            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex justify-end space-x-3">
                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                    class="inline-flex items-center px-4 py-2 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 text-sm font-medium rounded-lg shadow-sm transition">
                    Ubah Kategori
                </a>
                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-sm font-medium rounded-lg shadow-sm transition">
                        Hapus Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
