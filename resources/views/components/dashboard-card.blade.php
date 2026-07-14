@props([
    'title', 
    'value', 
    'iconBg' => 'bg-blue-50', 
    'iconColor' => 'text-blue-600'
])

<div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm flex items-center space-x-4">
    <div class="p-3 rounded-lg {{ $iconBg }} {{ $iconColor }}">
        {{ $slot }}
    </div>
    
    <div>
        <p class="text-xs font-semibold tracking-wide text-gray-400 uppercase">
            {{ $title }}
        </p>
        <p class="text-2xl font-bold text-gray-800 mt-0.5">
            {{ $value }}
        </p>
    </div>
</div>