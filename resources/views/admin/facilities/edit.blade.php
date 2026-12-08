@extends('layouts.admin')

@section('title', 'Ubah Fasilitas - ' . $facility->nama_fasilitas)
@section('page_title', 'Ubah Master Fasilitas')

@section('content')
<div class="max-w-xl mx-auto space-y-6">
    <div>
        <a href="{{ route('admin.facilities.index') }}" class="inline-flex items-center text-xs font-semibold text-slate-500 hover:text-blue-600 transition-colors">
            &larr; Kembali ke Master Fasilitas
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/60">
            <h1 class="text-lg font-bold text-slate-900">Ubah Nama Fasilitas</h1>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui nama master fasilitas yang digunakan pada ruangan kampus.</p>
        </div>

        <form action="{{ route('admin.facilities.update', $facility) }}" method="POST" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_fasilitas" class="siruka-label">
                    Nama Fasilitas <span class="text-rose-500">*</span>
                </label>
                <input type="text" id="nama_fasilitas" name="nama_fasilitas" value="{{ old('nama_fasilitas', $facility->nama_fasilitas) }}" required class="siruka-field">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-200">
                <a href="{{ route('admin.facilities.index') }}" class="siruka-secondary-button">Batal</a>
                <button type="submit" class="siruka-primary-button">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
