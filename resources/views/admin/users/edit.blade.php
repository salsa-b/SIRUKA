@extends('layouts.admin')

@section('title', 'Ubah Pengguna - ' . $user->name)
@section('page_title', 'Ubah Pengguna')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Kelola Pengguna
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/60">
            <h1 class="text-lg font-bold text-slate-900">Edit Akun: {{ $user->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui data profil pengguna atau atur ulang kata sandi.</p>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="siruka-label">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="siruka-field">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="siruka-label">Email Kampus <span class="text-rose-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="siruka-field">
                </div>

                <div>
                    <label for="role" class="siruka-label">Role Akun <span class="text-rose-500">*</span></label>
                    <select id="role" name="role" required class="siruka-field">
                        <option value="peminjam" @selected(in_array(old('role', $user->role), ['peminjam', 'user'], true))>Peminjam (Mahasiswa)</option>
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Administrator</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nim_nip" class="siruka-label">NIM / NIP</label>
                    <input type="text" id="nim_nip" name="nim_nip" value="{{ old('nim_nip', $user->nim_nip) }}" class="siruka-field">
                </div>

                <div>
                    <label for="no_hp" class="siruka-label">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="siruka-field">
                </div>
            </div>

            <div>
                <label for="password" class="siruka-label">Ganti Kata Sandi (Kosongkan jika tidak diubah)</label>
                <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" class="siruka-field">
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.users.index') }}" class="siruka-secondary-button">Batal</a>
                <button type="submit" class="siruka-primary-button">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
