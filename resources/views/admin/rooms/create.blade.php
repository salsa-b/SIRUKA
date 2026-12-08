@extends('layouts.admin')

@section('title', 'Tambah Ruangan')
@section('page_title', 'Tambah Ruangan Baru')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.rooms.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Master Ruangan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/60">
            <h1 class="text-lg font-bold text-slate-900">Formulir Tambah Ruangan Baru</h1>
            <p class="text-xs text-slate-500 mt-0.5">Lengkapi identitas ruangan, kapasitas, status ketersediaan, dan daftar fasilitasnya.</p>
        </div>

        <form action="{{ route('admin.rooms.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="kode" class="siruka-label">Kode Ruangan <span class="text-rose-500">*</span></label>
                    <input id="kode" type="text" name="kode" value="{{ old('kode') }}" placeholder="Contoh: GIK-C-LT3" class="siruka-field" required>
                </div>
                <div>
                    <label for="nama" class="siruka-label">Nama Ruangan <span class="text-rose-500">*</span></label>
                    <input id="nama" type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Ruang Kuliah GIK C Lt. 3" class="siruka-field" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="gedung" class="siruka-label">Gedung <span class="text-rose-500">*</span></label>
                    <input id="gedung" type="text" name="gedung" value="{{ old('gedung') }}" placeholder="Gedung Ilmu Komputer" class="siruka-field" required>
                </div>
                <div>
                    <label for="lantai" class="siruka-label">Lantai <span class="text-rose-500">*</span></label>
                    <input id="lantai" type="number" name="lantai" min="1" value="{{ old('lantai', 1) }}" class="siruka-field" required>
                </div>
                <div>
                    <label for="kapasitas" class="siruka-label">Kapasitas (Orang) <span class="text-rose-500">*</span></label>
                    <input id="kapasitas" type="number" name="kapasitas" min="1" value="{{ old('kapasitas', 40) }}" class="siruka-field" required>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="status" class="siruka-label">Status Ruangan <span class="text-rose-500">*</span></label>
                    <select id="status" name="status" class="siruka-field" required>
                        <option value="tersedia" @selected(old('status', 'tersedia') === 'tersedia')>Tersedia</option>
                        <option value="maintenance" @selected(old('status') === 'maintenance')>Maintenance</option>
                    </select>
                </div>
                <div>
                    <label for="foto" class="siruka-label">Foto Ruangan (Opsional, maks. 2MB)</label>
                    <input id="foto" type="file" name="foto" accept="image/*" class="siruka-field file:mr-4 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                </div>
            </div>

            <div>
                <label class="siruka-label">Fasilitas Tersedia</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 p-4 rounded-xl border border-slate-200 bg-slate-50/50">
                    @foreach($facilities as $f)
                        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                            <input type="checkbox" name="facilities[]" value="{{ $f->id }}" @checked(in_array($f->id, old('facilities', []))) class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            <span>{{ $f->nama_fasilitas }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="deskripsi" class="siruka-label">Deskripsi Ruangan</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" placeholder="Jelaskan kegunaan atau keterangan tambahan ruangan..." class="siruka-field">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.rooms.index') }}" class="siruka-secondary-button">Batal</a>
                <button type="submit" class="siruka-primary-button">Simpan Ruangan</button>
            </div>
        </form>
    </div>
</div>
@endsection
