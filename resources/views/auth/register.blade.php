@extends('layouts.app')

@section('title', 'Daftar Akun Peminjam')

@section('content')
<div class="min-h-[85vh] flex flex-col justify-center py-12 sm:py-16 px-4 sm:px-6 lg:px-8 bg-slate-50">
    <div class="sm:mx-auto sm:w-full sm:max-w-lg text-center">
        <div class="inline-flex items-center gap-3 px-4 py-2 rounded-2xl siruka-auth-brand text-white shadow-md mb-5">
            <img src="{{ asset('images/logo-unila-transparent.png') }}" alt="Logo Universitas Lampung" class="unila-logo-image h-8 w-8">
            <div class="text-left">
                <span class="block text-sm font-extrabold tracking-tight leading-tight">SIRUKA</span>
                <span class="block text-[10px] font-semibold text-blue-100 uppercase tracking-wider leading-tight">Ilkom FMIPA Unila</span>
            </div>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Registrasi Mahasiswa</h1>
        <p class="mt-2.5 text-sm text-slate-500 leading-relaxed">
            Daftarkan akun mahasiswa Anda untuk mengajukan peminjaman ruangan kampus secara online.
        </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-lg">
        <div class="bg-white py-8 px-6 sm:px-9 shadow-sm rounded-2xl border border-slate-200">
            <form class="space-y-5" action="{{ route('register.post') }}" method="POST">
                @csrf

                <div>
                    <label for="name" class="siruka-label">Nama Lengkap Mahasiswa <span class="text-rose-500">*</span></label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                        class="siruka-field"
                        placeholder="Contoh: Alya Putri Rahmadani">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="nim_nip" class="siruka-label">NIM (Nomor Induk Mahasiswa) <span class="text-rose-500">*</span></label>
                        <input id="nim_nip" name="nim_nip" type="text" required value="{{ old('nim_nip') }}"
                            class="siruka-field tabular-nums"
                            placeholder="Contoh: 2217051015">
                    </div>

                    <div>
                        <label for="no_hp" class="siruka-label">No. HP / WhatsApp <span class="text-rose-500">*</span></label>
                        <input id="no_hp" name="no_hp" type="text" required value="{{ old('no_hp') }}"
                            class="siruka-field tabular-nums"
                            placeholder="08123456789">
                    </div>
                </div>

                <div>
                    <label for="email" class="siruka-label">Alamat Email Kampus <span class="text-rose-500">*</span></label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                        class="siruka-field"
                        placeholder="nama@student.unila.ac.id">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="siruka-label">Kata Sandi <span class="text-rose-500">*</span></label>
                        <input id="password" name="password" type="password" required
                            class="siruka-field"
                            placeholder="Min. 6 karakter">
                    </div>

                    <div>
                        <label for="password_confirmation" class="siruka-label">Ulangi Kata Sandi <span class="text-rose-500">*</span></label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="siruka-field"
                            placeholder="Konfirmasi kata sandi">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="siruka-primary-button w-full">
                        Daftar Sebagai Peminjam
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-600">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline ml-1">
                        Masuk di sini
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
