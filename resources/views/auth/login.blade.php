@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-6 bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-gray-100">
        
        <!-- Header -->
        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-900">Masuk ke GudangApp</h2>
            <p class="text-xs text-gray-500 mt-1">Masukkan kredensial Anda untuk mengelola inventaris</p>
        </div>

        <!-- Form Login -->
        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Username / Email Field -->
            <div>
                <label for="login" class="block text-xs font-semibold text-gray-700 mb-1">Username atau Email</label>
                <input type="text" name="login" id="login" value="{{ old('login') }}" required autofocus
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Masukkan username atau email">
                @error('login')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password Field -->
            <div>
                <label for="password" class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-3.5 py-2.5 border border-gray-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="••••••••">
                @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                class="w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl text-sm shadow-sm transition duration-150 ease-in-out">
                Masuk Sistem
            </button>
        </form>

        <!-- Footer Link -->
        <div class="text-center text-xs text-gray-500 border-t border-gray-100 pt-4">
            Belum memiliki akun? 
            <a href="{{ route('register') }}" class="text-blue-600 font-semibold hover:underline">Daftar sekarang</a>
        </div>
    </div>
</div>
@endsection