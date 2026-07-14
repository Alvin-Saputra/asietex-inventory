@props(['type' => 'success', 'message'])

@php
    // Menentukan warna berdasarkan tipe alert (bersih dan tidak mencolok)
    $classes = $type === 'success' 
        ? 'bg-emerald-50 border-emerald-500 text-emerald-800' 
        : 'bg-rose-50 border-rose-500 text-rose-800';
@endphp

@if($message)
    <div class="mb-4 p-4 border-l-4 rounded-r-lg shadow-sm {{ $classes }}">
        {{ $message }}
    </div>
@endif