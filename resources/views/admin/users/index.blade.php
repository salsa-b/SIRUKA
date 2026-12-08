@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('page_title', 'Kelola Pengguna')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="siruka-page-eyebrow">Master Data</p>
            <h1 class="siruka-page-title">Kelola Pengguna</h1>
            <p class="siruka-page-subtitle">Cari, tambah, dan kelola akun mahasiswa peminjam maupun administrator.</p>
        </div>
        <button type="button" class="siruka-primary-button self-start sm:self-auto" onclick="document.getElementById('user-create-modal').showModal()">
            + Tambah Pengguna
        </button>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="siruka-label">Cari Nama, Email, atau NIM / NIP</label>
                <input type="search" name="search" value="{{ request('search') }}" placeholder="Ketik kata kunci..." class="siruka-field">
            </div>
            <div>
                <label class="siruka-label">Peran Akun</label>
                <select name="role" class="siruka-field">
                    <option value="">Semua Peran</option>
                    <option value="peminjam" @selected(request('role') === 'peminjam')>Peminjam (Mahasiswa)</option>
                    <option value="admin" @selected(request('role') === 'admin')>Administrator</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="siruka-primary-button flex-1">Cari</button>
                @if(request()->hasAny(['search', 'role']))
                    <a href="{{ route('admin.users.index') }}" class="siruka-secondary-button">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-6 py-4">
            <h2 class="text-base font-bold text-slate-900">Daftar Pengguna Terdaftar</h2>
            <p class="mt-0.5 text-xs text-slate-500 tabular-nums">{{ $users->total() }} akun terdaftar</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">NIM / NIP</th>
                        <th class="px-6 py-4">Email &amp; No. HP</th>
                        <th class="px-6 py-4">Peran</th>
                        <th class="px-6 py-4">Total Booking</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($users as $user)
                        <tr class="transition-colors">
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-slate-600 tabular-nums">{{ $user->nim_nip ?: '—' }}</td>
                            <td class="px-6 py-4">
                                <div class="text-slate-800 font-medium">{{ $user->email }}</div>
                                <div class="text-xs text-slate-500 tabular-nums">{{ $user->no_hp ?: '—' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($user->role === 'admin')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">Administrator</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">Peminjam</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 font-semibold text-slate-700 tabular-nums">{{ $user->bookings_count }}</td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <div class="room-actions">
                                    @if($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Hapus pengguna ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="siruka-pill siruka-pill-rose">Hapus</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-slate-400 font-medium">Akun aktif</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-sm text-slate-500">Pengguna tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">{{ $users->links() }}</div>
        @endif
    </section>

    <dialog id="user-create-modal" class="siruka-modal">
        <div class="siruka-modal__header">
            <div>
                <h2 class="text-base font-bold text-slate-900">Tambah Pengguna Baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Masukkan informasi akun mahasiswa atau administrator baru.</p>
            </div>
            <button type="button" class="siruka-modal__close" onclick="this.closest('dialog').close()" aria-label="Tutup">&times;</button>
        </div>
        <form action="{{ route('admin.users.store') }}" method="POST" class="user-create-form mt-5">
            @csrf
            <label>Nama Lengkap <span class="text-rose-500">*</span><input name="name" value="{{ old('name') }}" required maxlength="255" placeholder="Contoh: Alya Zahra"></label>
            <label>Email Kampus <span class="text-rose-500">*</span><input type="email" name="email" value="{{ old('email') }}" required maxlength="255" placeholder="nama@siruka.ac.id"></label>
            <label>NIM / NIP<input name="nim_nip" value="{{ old('nim_nip') }}" maxlength="50" placeholder="Contoh: 2217051015"></label>
            <label>No. HP / WhatsApp<input name="no_hp" value="{{ old('no_hp') }}" maxlength="20" placeholder="08123456789"></label>
            <label>Peran Akun <span class="text-rose-500">*</span><select name="role" required><option value="peminjam" @selected(old('role', 'peminjam') === 'peminjam')>Peminjam (Mahasiswa)</option><option value="admin" @selected(old('role') === 'admin')>Administrator</option></select></label>
            <label>Kata Sandi <span class="text-rose-500">*</span><input type="password" name="password" required minlength="6" autocomplete="new-password" placeholder="Min. 6 karakter"></label>
            <div class="user-create-form__actions">
                <button type="button" class="siruka-secondary-button" onclick="this.closest('dialog').close()">Batal</button>
                <button type="submit" class="siruka-primary-button">Simpan Pengguna</button>
            </div>
        </form>
    </dialog>
</div>
@if($errors->any())
<script>document.addEventListener('DOMContentLoaded', () => document.getElementById('user-create-modal').showModal());</script>
@endif
@endsection
