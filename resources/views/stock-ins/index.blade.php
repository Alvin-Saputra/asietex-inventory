@extends('layouts.app')

@section('header_title', 'Transaksi Barang Masuk (Stock In)')

@section('content')
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800">Riwayat Log Barang Masuk</h2>
            <x-button type="button" variant="success">
                <a href="{{ route('stock-ins.create') }}"
                    class="inline-flex items-center px-4 py-2  text-white text-sm font-medium rounded-lg shadow-sm transition">
                    <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Catat Barang Masuk
                </a>
            </x-button>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-500">
                    <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th scope="col" class="px-6 py-3 w-16 text-center">No</th>
                            <th scope="col" class="px-6 py-3">Tanggal</th>
                            <th scope="col" class="px-6 py-3">Nama Produk / Barang</th>
                            <th scope="col" class="px-6 py-3 text-center">Jumlah Masuk</th>
                            <th scope="col" class="px-6 py-3">Catatan</th>
                            <th scope="col" class="px-6 py-3 w-32 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($stockIns as $index => $log)
                            <tr class="bg-white hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-center font-medium text-gray-900">
                                    {{ $stockIns->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 text-gray-900 whitespace-nowrap">
                                    {{ $log->date->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-gray-900">
                                    {{ $log->productRelations->name ?? 'Produk Terhapus' }}
                                </td>
                                <td class="px-6 py-4 text-center font-bold text-emerald-600">
                                    +{{ number_format($log->quantity) }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 max-w-xs truncate">
                                    {{ $log->note ?? '-' }}
                                </td>
                                <td class="px-6 py-4 flex items-center justify-center space-x-2">
                                    <a href="{{ route('stock-ins.show', $log->id) }}"
                                        class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 rounded-md text-xs font-medium transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('stock-ins.edit', $log->id) }}"
                                        class="inline-flex items-center px-2.5 py-1.5 bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200 rounded-md text-xs font-medium transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('stock-ins.destroy', $log->id) }}" method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus log ini? Stok produk akan dikurangi kembali.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200 rounded-md text-xs font-medium transition">
                                            Hapus Log
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                                    Belum ada riwayat transaksi barang masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($stockIns->hasPages())
                <div class="p-4 bg-gray-50 border-t border-gray-200">
                    {{ $stockIns->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
