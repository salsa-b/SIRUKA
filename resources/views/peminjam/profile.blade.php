@extends('layouts.peminjam')

@section('title', 'Profil Saya — SIRUKA')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
    <h1 class="text-2xl font-bold text-slate-900">Profil Peminjam</h1>
    <p class="mt-1 text-sm text-slate-500">Perbarui informasi identitas dan kontak akun Anda.</p>

    <form method="POST" action="{{ route('peminjam.profile.update') }}" class="mt-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="nim_nip" class="block text-sm font-medium text-slate-700 mb-1">NIM / NIP</label>
                <input id="nim_nip" type="text" name="nim_nip" value="{{ old('nim_nip', $user->nim_nip) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label for="no_hp" class="block text-sm font-medium text-slate-700 mb-1">No. HP / WhatsApp</label>
                <input id="no_hp" type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password Baru (Opsional)</label>
                <input id="password" type="password" name="password" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>
        </div>
        <div class="pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">Simpan Profil</button>
        </div>
    </form>
</div>
@endsection
