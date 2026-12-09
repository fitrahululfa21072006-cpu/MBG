
<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Sekolah</label>
        <select name="sekolah_id" class="form-select" required>
            <option value="">-- Pilih Sekolah --</option>

            @foreach ($sekolahs as $sekolah)
                <option value="{{ $sekolah->id }}"
                    @selected(old('sekolah_id', $jadwalDistribusi?->sekolah_id) == $sekolah->id)>
                    {{ $sekolah->nama_sekolah }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Menu Makanan</label>
        <select name="menu_makanan_id" class="form-select" required>
            <option value="">-- Pilih Menu Makanan --</option>

            @foreach ($menuMakanans as $menu)
                <option value="{{ $menu->id }}"
                    @selected(old('menu_makanan_id', $jadwalDistribusi?->menu_makanan_id) == $menu->id)>
                    {{ $menu->nama_menu }}
                </option>
            @endforeach
        </select>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Distribusi</label>
        <input type="date" name="tanggal_distribusi"
            class="form-control"
            value="{{ old('tanggal_distribusi', $jadwalDistribusi?->tanggal_distribusi?->format('Y-m-d')) }}"
            required>
    </div>

    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Distribusi</label>
        <input type="time" name="jam_distribusi"
            class="form-control"
            value="{{ old('jam_distribusi', $jadwalDistribusi?->jam_distribusi) }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Jumlah Porsi</label>
    <input type="number" name="jumlah_porsi"
        class="form-control" min="1"
        value="{{ old('jumlah_porsi', $jadwalDistribusi?->jumlah_porsi) }}"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        @foreach (['Terjadwal', 'Dalam Proses', 'Selesai'] as $status)
            <option value="{{ $status }}"
                @selected(old('status', $jadwalDistribusi?->status ?? 'Terjadwal') == $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" class="form-control" rows="3">{{ old('keterangan', $jadwalDistribusi?->keterangan) }}</textarea>
</div>
