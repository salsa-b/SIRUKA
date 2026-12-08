@extends('layouts.app')

@section('title', 'Masuk ke Akun')

@section('content')
<div class="min-h-[80vh] flex flex-col justify-center py-12 sm:py-16 px-4 sm:px-6 lg:px-8 bg-slate-50">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
        <div class="inline-flex items-center gap-3 px-4 py-2 rounded-2xl siruka-auth-brand text-white shadow-md mb-5">
            <img src="{{ asset('images/logo-unila-transparent.png') }}" alt="Logo Universitas Lampung" class="unila-logo-image h-8 w-8">
            <div class="text-left">
                <span class="block text-sm font-extrabold tracking-tight leading-tight">SIRUKA</span>
                <span class="block text-[10px] font-semibold text-blue-100 uppercase tracking-wider leading-tight">Ilkom FMIPA Unila</span>
            </div>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Masuk ke Akun Anda</h1>
        <p class="mt-2.5 text-sm text-slate-500 leading-relaxed">
            Sistem Booking Ruangan Jurusan Ilmu Komputer FMIPA Universitas Lampung
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
        <div class="bg-white py-8 px-6 sm:px-9 shadow-sm rounded-2xl border border-slate-200">
            <form class="space-y-5" action="{{ route('login.post') }}" method="POST">
                @csrf

                <div>
                    <label for="login" class="siruka-label">Email Kampus atau NIM</label>
                    <input id="login" name="login" type="text" autocomplete="username" required
                        value="{{ old('login', old('email', $defaultLogin ?? $defaultEmail ?? '')) }}"
                        class="siruka-field"
                        placeholder="admin@siruka.ac.id atau NIM (cth: 2217051015)">
                    @error('login')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="siruka-label">Kata Sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        value="{{ $defaultPassword ?? '' }}"
                        class="siruka-field"
                        placeholder="Masukkan kata sandi">
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label for="remember" class="inline-flex items-center gap-2.5 text-xs font-medium text-slate-600 cursor-pointer">
                        <input id="remember" name="remember" type="checkbox"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <div class="pt-1">
                    <button type="submit" class="siruka-primary-button w-full">
                        Masuk Sekarang
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-600">
                    Belum punya akun peminjam?
                    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline ml-1">
                        Daftar akun baru
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
