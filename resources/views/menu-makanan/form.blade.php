
@php
    $menu = $menuMakanan ?? null;
@endphp

<div class="mb-3">
    <label class="form-label">Nama Menu</label>
    <input type="text" name="nama_menu" class="form-control" value="{{ old('nama_menu', $menu?->nama_menu) }}" required>
    @error('nama_menu') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Kategori</label>
    <input type="text" name="kategori" class="form-control" value="{{ old('kategori', $menu?->kategori) }}">
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $menu?->deskripsi) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Komposisi</label>
    <textarea name="komposisi" class="form-control">{{ old('komposisi', $menu?->komposisi) }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Kalori (kkal)</label>
        <input type="number" name="kalori" class="form-control" min="0" value="{{ old('kalori', $menu?->kalori ?? 0) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" class="form-control" min="0" step="0.01" value="{{ old('harga', $menu?->harga ?? 0) }}" required>
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Tanggal Menu</label>
    <input type="date" name="tanggal_menu" class="form-control" value="{{ old('tanggal_menu', $menu?->tanggal_menu?->format('Y-m-d')) }}">
</div>

<div class="mb-3">
    <label class="form-label">Gambar Menu</label>
    <input type="file" name="gambar" class="form-control" accept="image/*">
    @if($menu?->gambar)
        <img src="{{ asset('storage/'.$menu->gambar) }}" width="120" class="mt-2">
    @endif
    @error('gambar') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        <option value="Aktif" @selected(old('status', $menu?->status ?? 'Aktif') == 'Aktif')>Aktif</option>
        <option value="Tidak Aktif" @selected(old('status', $menu?->status ?? 'Aktif') == 'Tidak Aktif')>Tidak Aktif</option>
    </select>
</div>
