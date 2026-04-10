@extends('layouts.app')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 card-glass p-10 shadow-2xl">
        <div class="text-center">
            <h2 class="text-3xl font-extrabold text-gray-900">Mulai Menulis</h2>
            <p class="mt-2 text-sm text-gray-500">Dapatkan ID Penulis Anda dan terbitkan buku impian</p>
        </div>
        
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-8 space-y-6">
            <a href="{{ route('auth.google') }}" class="w-full flex items-center justify-center gap-3 bg-white border border-gray-200 py-3 rounded-2xl font-bold text-gray-700 hover:bg-gray-50 transition-all shadow-sm">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="#EA4335" d="M12.48 10.92v3.28h7.84c-.24 1.84-.908 3.152-1.928 4.172-1.2 1.2-3.08 2.48-6.16 2.48-4.96 0-8.912-4.012-8.912-8.912s3.952-8.912 8.912-8.912c2.68 0 4.652 1.06 6.064 2.412l2.308-2.308C18.428 1.48 15.696 0 12.24 0c-6.632 0-12 5.368-12 12s5.368 12 12 12c3.568 0 6.64-1.124 8.8-3.4 2.24-2.24 3.092-5.384 3.092-8.032 0-.776-.064-1.528-.184-2.24h-11.472z"/>
                </svg>
                Daftar dengan Google
            </a>

            <div class="relative py-2">
                <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-gray-400">Atau daftar manual</span></div>
            </div>

            <form action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <input type="text" name="name" placeholder="Nama Lengkap" required class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white transiton-all">
                </div>
                <div>
                    <input type="email" name="email" placeholder="Alamat Email" required class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white transiton-all">
                </div>
                <div>
                    <input type="password" name="password" placeholder="Password (Min. 8 Karakter)" required class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white transiton-all">
                </div>
                <div>
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required class="w-full border-gray-200 rounded-xl p-3 bg-gray-50 focus:bg-white transiton-all">
                </div>
                
                <button type="submit" class="w-full btn-primary text-white py-4 rounded-2xl font-bold text-lg shadow-lg">Buat Akun Penulis</button>
            </form>

            <p class="text-center text-sm text-gray-500 space-x-1">
                <span>Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="text-green-600 font-bold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </div>
</div>
@endsection
