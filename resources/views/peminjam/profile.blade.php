@extends('layouts.peminjam')

@section('title', 'Profil Akun Saya')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div>
        <p class="siruka-page-eyebrow">Pengaturan Akun</p>
        <h1 class="siruka-page-title">Profil Akun Saya</h1>
        <p class="siruka-page-subtitle">Perbarui informasi kontak atau kata sandi akun SIRUKA Anda.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 sm:px-8 py-6 border-b border-slate-200 bg-slate-50/60 flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl siruka-auth-brand flex items-center justify-center text-white text-xl font-bold shadow-sm flex-shrink-0">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div class="min-w-0">
                <h2 class="text-lg font-bold text-slate-900 truncate">{{ $user->name }}</h2>
                <p class="text-xs text-slate-500 mt-1 tabular-nums">
                    NIM: <span class="font-semibold text-slate-700">{{ $user->nim_nip ?? 'Belum disetel' }}</span>
                    &bull; Peran: <span class="text-blue-700 font-semibold">{{ $user->role_label }}</span>
                </p>
            </div>
        </div>

        <form action="{{ route('peminjam.profile.update') }}" method="POST" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Informasi Profil</h3>

                <div>
                    <label for="name" class="siruka-label">
                        Nama Lengkap Mahasiswa <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="siruka-field">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="siruka-label">Alamat Email (Tidak dapat diubah)</label>
                        <input type="email" value="{{ $user->email }}" disabled
                            class="siruka-field bg-slate-100 text-slate-500 cursor-not-allowed">
                    </div>

                    <div>
                        <label for="no_hp" class="siruka-label">Nomor WhatsApp / HP</label>
                        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                            placeholder="08123456789" class="siruka-field tabular-nums">
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-200 space-y-5">
                <div>
                    <h3 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Ganti Kata Sandi</h3>
                    <p class="text-xs text-slate-500 mt-1">Kosongkan bagian ini jika Anda tidak ingin mengubah kata sandi.</p>
                </div>

                <div>
                    <label for="current_password" class="siruka-label">Kata Sandi Saat Ini</label>
                    <input type="password" id="current_password" name="current_password" placeholder="Masukkan kata sandi saat ini" class="siruka-field">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="new_password" class="siruka-label">Kata Sandi Baru</label>
                        <input type="password" id="new_password" name="new_password" placeholder="Min. 6 karakter" class="siruka-field">
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="siruka-label">Ulangi Kata Sandi Baru</label>
                        <input type="password" id="new_password_confirmation" name="new_password_confirmation" placeholder="Konfirmasi sandi baru" class="siruka-field">
                    </div>
                </div>
            </div>

            <div class="pt-5 border-t border-slate-200 flex justify-end">
                <button type="submit" class="siruka-primary-button">Simpan Perubahan Profil</button>
            </div>
        </form>
    </div>
</div>
@endsection
