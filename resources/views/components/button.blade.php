@props(['variant' => 'primary'])

@php
    $baseClasses = 'inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg shadow-sm transition focus:outline-none';
    
    $variants = [
        'primary'   => 'bg-blue-600 hover:bg-blue-700 text-white',
        'secondary' => 'bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100',
        'success'   => 'bg-emerald-600 hover:bg-emerald-700 text-white',
        'warning'   => 'bg-amber-50 border border-amber-200 text-amber-700 hover:bg-amber-100',
        'danger'    => 'bg-rose-50 border border-rose-200 text-rose-700 hover:bg-rose-100',
    ];

    $variantClasses = $variants[$variant] ?? $variants['primary'];
@endphp

<button {{ $attributes->merge(['type' => 'submit', 'class' => $baseClasses . ' ' . $variantClasses]) }}>
    {{ $slot }}
</button>