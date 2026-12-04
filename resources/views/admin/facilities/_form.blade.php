<form method="post" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}">
    @csrf
    @if ($facility->exists) @method('put') @endif
    <label for="name">Nama fasilitas</label>
    <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $facility->name) }}">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $facility->description) }}</textarea>
    <p class="actions"><button type="submit">{{ $facility->exists ? 'Simpan perubahan' : 'Simpan fasilitas' }}</button><a href="{{ route('admin.facilities.index') }}">Batal</a></p>
</form>
