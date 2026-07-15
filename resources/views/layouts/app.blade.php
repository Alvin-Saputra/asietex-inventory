<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory System - PT Asietex</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased text-gray-800">

    <div class="flex min-h-screen">
        <aside class="w-64 bg-slate-900 text-white flex flex-col justify-between hidden md:flex">
            <div>
                <div class="p-5 text-xl font-bold tracking-wider border-b border-slate-800 text-center">
                    ASIETEX LOGISTIC
                </div>
                <nav class="mt-6 px-4 space-y-2">
                    <a href="{{ route('dashboard') }}"
                        class="flex items-center px-4 py-2.5 rounded-lg transition {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="font-medium">Dashboard</span>
                    </a>
                    
                      @if(Auth::check() && Auth::user()->role === 'admin')
                    <div class="pt-4 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider px-4">Master
                        Data</div>
                  
                    <a href="{{ route('categories.index') }}"
                        class="flex items-center px-4 py-2.5 rounded-lg transition {{ request()->routeIs('categories.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="font-medium">Kategori Barang</span>
                    </a>
                    @endif

                     @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('suppliers.index') }}"
                        class="flex items-center px-4 py-2.5 rounded-lg transition {{ request()->routeIs('suppliers.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="font-medium">Supplier</span>
                    </a>
                    @endif

                     @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('products.index') }}"
                        class="flex items-center px-4 py-2.5 rounded-lg transition {{ request()->routeIs('products.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="font-medium">Produk / Barang</span>
                    </a>
                     @endif

                     @if(Auth::check() && Auth::user()->role === 'admin')
                    <a href="{{ route('users.index') }}"
                        class="flex items-center px-4 py-2.5 rounded-lg transition {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="font-medium">Master User</span>
                    </a>
                     @endif

                    <div class="pt-4 pb-2 text-xs font-semibold text-slate-500 uppercase tracking-wider px-4">Transaksi
                    </div>
                    <a href="{{ route('stock-ins.index') }}"
                        class="flex items-center px-4 py-2.5 rounded-lg transition {{ request()->routeIs('stock-ins.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="font-medium">Barang Masuk</span>
                    </a>
                    <a href="{{ route('stock-outs.index') }}"
                        class="flex items-center px-4 py-2.5 rounded-lg transition {{ request()->routeIs('stock-outs.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}">
                        <span class="font-medium">Barang Keluar</span>
                    </a>


                </nav>
            </div>
            <div class="p-4 border-t border-slate-800 text-xs text-slate-500 text-center">
                &copy; 2026 PT Asietex
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0 overflow-x-hidden">
            <header class="bg-white shadow-sm border-b border-gray-200 h-16 flex items-center justify-between px-6">
                <h1 class="text-lg font-semibold text-gray-700">@yield('header_title', 'Sistem Informasi Inventory')</h1>
                <div class="flex items-center space-x-3">
                    <span class="text-sm font-medium text-gray-600">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-dropdown-link :href="route('logout')"
                            onclick="event.preventDefault();
                 if (confirm('Apakah Anda yakin ingin keluar dari sistem?')) {
                     this.closest('form').submit();
                 }">
                            {{ __('Log Out') }}
                        </x-dropdown-link>
                    </form>
                </div>
            </header>

            <main class="p-6 flex-1">
                @if (session('success'))
                    <div
                        class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-lg shadow-sm">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="mb-4 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-r-lg shadow-sm">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

</body>

</html>
