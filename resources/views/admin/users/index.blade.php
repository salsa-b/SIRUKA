@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — SIRUKA')
@section('header', 'Manajemen Pengguna')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, NIM/NIP..." class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
            <select name="role" class="rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="peminjam" @selected(request('role') === 'peminjam')>Peminjam</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 text-white text-sm font-medium hover:bg-slate-900">Filter</button>
        </form>
        <a href="{{ route('admin.users.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700 transition">+ Tambah Pengguna</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-slate-500 text-xs uppercase">
                    <th class="py-3 px-3">Nama</th>
                    <th class="py-3 px-3">Email</th>
                    <th class="py-3 px-3">NIM / NIP</th>
                    <th class="py-3 px-3">No. HP</th>
                    <th class="py-3 px-3">Role</th>
                    <th class="py-3 px-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($users as $user)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-3 font-medium text-slate-900">{{ $user->name }}</td>
                        <td class="py-3 px-3 text-slate-600">{{ $user->email }}</td>
                        <td class="py-3 px-3 text-slate-600">{{ $user->nim_nip ?? '-' }}</td>
                        <td class="py-3 px-3 text-slate-600">{{ $user->no_hp ?? '-' }}</td>
                        <td class="py-3 px-3">
                            @if ($user->isAdmin())
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">Admin</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">Peminjam</span>
                            @endif
                        </td>
                        <td class="py-3 px-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.users.edit', $user) }}" class="inline-block px-3 py-1 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-medium">Edit</a>
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Yakin ingin menghapus pengguna ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-600 hover:text-white text-xs font-medium transition">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-slate-500">Belum ada data pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $users->links() }}</div>
</div>
@endsection
