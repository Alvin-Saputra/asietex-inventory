@extends('layouts.app')

@section('header_title', 'Ubah Data Pengguna')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-gray-800">Form Edit Pengguna (User)</h2>
            <a href="{{ route('users.index') }}"
                class="text-sm font-medium text-gray-600 hover:text-gray-900 transition flex items-center">
                <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Kembali ke Daftar
            </a>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span
                            class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}"
                        class="w-full px-3 py-2 border @error('name') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                        placeholder="Masukkan nama lengkap pengguna" required>
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email <span
                            class="text-rose-500">*</span></label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                        class="w-full px-3 py-2 border @error('email') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                        placeholder="contoh: admin@asietex.co.id" required>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>


                <div>
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-1">Pilih Role <span
                            class="text-rose-500">*</span></label>
                    <select name="role" id="role"
                        class="w-full px-3 py-2 border @error('role') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                        required>
                        <option value="">-- Pilih Role --</option>
                         <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                    </select>
                    @error('role')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-4 border-t border-gray-100">
                    <h3 class="text-sm font-bold text-gray-800">Ganti Password (Opsional)</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Kosongkan kolom di bawah ini jika Anda tidak ingin mengubah
                        password user.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                        <input type="password" name="password" id="password"
                            class="w-full px-3 py-2 border @error('password') border-rose-500 focus:ring-rose-500 focus:border-rose-500 @else border-gray-300 focus:ring-blue-500 focus:border-blue-500 @enderror rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                            placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi
                            Password Baru</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full px-3 py-2 border border-gray-300 focus:ring-blue-500 focus:border-blue-500 rounded-lg shadow-sm focus:outline-none focus:ring-1 text-sm transition"
                            placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-2 border-t border-gray-100">
                    <a href="{{ route('users.index') }}"
                        class="px-4 py-2 bg-gray-50 border border-gray-200 text-gray-700 hover:bg-gray-100 text-sm font-medium rounded-lg transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg shadow-sm transition">
                        Perbarui User
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
