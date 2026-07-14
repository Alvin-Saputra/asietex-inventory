@extends('layouts.app')

@section('header_title', 'Dashboard Utama')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
        <h2 class="text-xl font-bold text-gray-800">Selamat Datang di Sistem Kontrol Stok Gudang</h2>
        <p class="text-sm text-gray-500 mt-1">Gunakan panel ini untuk memonitoring master data logistic beserta ringkasan sirkulasi barang masuk dan keluar.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <x-dashboard-card title="Total Barang" :value="$totalProducts" iconBg="bg-blue-50" iconColor="text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
            </svg>
        </x-dashboard-card>

        <x-dashboard-card title="Total Supplier" :value="$totalSuppliers" iconBg="bg-amber-50" iconColor="text-amber-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
            </svg>
        </x-dashboard-card>

        <x-dashboard-card title="Log Masuk" :value="$totalStockIns" iconBg="bg-emerald-50" iconColor="text-emerald-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 11l3-3m0 0l3 3m-3-3v8m0-13a9 9 0 110 18 9 9 0 010-18z"></path>
            </svg>
        </x-dashboard-card>

        <x-dashboard-card title="Log Keluar" :value="$totalStockOuts" iconBg="bg-rose-50" iconColor="text-rose-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13l-3 3m0 0l-3-3m3 3V8m0-3a9 9 0 110 18 9 9 0 010-18z"></path>
            </svg>
        </x-dashboard-card>

    </div>
</div>
@endsection