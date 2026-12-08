@extends('layouts.admin')

@section('title', 'Tambah Pengguna Baru')
@section('page_title', 'Tambah Pengguna')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Kelola Pengguna
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/60">
            <h1 class="text-lg font-bold text-slate-900">Formulir Tambah Akun Pengguna</h1>
            <p class="text-xs text-slate-500 mt-0.5">Buat akun baru untuk mahasiswa peminjam atau staf administrator.</p>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="p-6 space-y-5">
            @csrf

            <div>
                <label for="name" class="siruka-label">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Alya Putri Rahmadani" class="siruka-field">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="siruka-label">Email Kampus <span class="text-rose-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@siruka.ac.id" class="siruka-field">
                </div>

                <div>
                    <label for="role" class="siruka-label">Role Akun <span class="text-rose-500">*</span></label>
                    <select id="role" name="role" required class="siruka-field">
                        <option value="peminjam" @selected(old('role', 'peminjam') === 'peminjam')>Peminjam (Mahasiswa)</option>
                        <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nim_nip" class="siruka-label">NIM / NIP</label>
                    <input type="text" id="nim_nip" name="nim_nip" value="{{ old('nim_nip') }}" placeholder="Contoh: 2217051015" class="siruka-field">
                </div>

                <div>
                    <label for="no_hp" class="siruka-label">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="Contoh: 08123456789" class="siruka-field">
                </div>
            </div>

            <div>
                <label for="password" class="siruka-label">Kata Sandi <span class="text-rose-500">*</span></label>
                <input type="password" id="password" name="password" required placeholder="Min. 6 karakter" class="siruka-field">
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="siruka-secondary-button">Batal</a>
                <button type="submit" class="siruka-primary-button">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>
@endsection
