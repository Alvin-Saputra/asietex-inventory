@extends('layouts.app')

@section('header_title', 'Tambah Supplier Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-xl font-bold text-gray-800">Form Supplier</h2>
        <a href="{{ route('suppliers.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition flex items-center">
            <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
        <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')
             
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Supplier <span class="text-rose-500">*</span></label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    value="{{ old('name', $supplier->name) }}"
                    class="w-full px-3 py-2 border @error('name') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                    placeholder="Masukkan nama kategori (contoh: PT. XYZ)"
                    required
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>


             <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-1">Nomor Telepon <span class="text-rose-500">*</span></label>
                <input 
                    type="number" 
                    name="phone" 
                    id="phone" 
                    value="{{ old('phone', $supplier->phone) }}"
                    class="w-full px-3 py-2 border @error('phone') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                    placeholder="Masukkan nomor telepon (contoh: 08123456789)"
                    required
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Supplier</label>
                <textarea 
                    name="address" 
                    id="address" 
                    rows="4" 
                    class="w-full px-3 py-2 border @error('address') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                    placeholder="Masukkan alamat supplier ini..."
                >{{ old('address', $supplier->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-100">
                  <x-button type="button" variant="secondary">
                <a href="{{ route('suppliers.index') }}" class="text-gray-700 text-sm font-medium rounded-lg transition">
                    Batal
                </a>
                  </x-button>
                <x-button type="submit" class="px-4 py-2  text-white text-sm font-medium rounded-lg shadow-sm transition">
                    Simpan Data
                </x-button>
            </div>
        </form>
    </div>
</div>
@endsection