
<div class="mb-3">
    <label class="form-label">Jadwal Distribusi</label>
    <select name="jadwal_distribusi_id" class="form-select" required>
        <option value="">Pilih Jadwal</option>
        @foreach($jadwals as $jadwal)
            <option value="{{ $jadwal->id }}" @selected(old('jadwal_distribusi_id', $penyaluran?->jadwal_distribusi_id ?? '') == $jadwal->id)>
                {{ $jadwal->sekolah->nama_sekolah }} - {{ $jadwal->menuMakanan->nama_menu }} ({{ $jadwal->tanggal_distribusi->format('d-m-Y') }})
            </option>
        @endforeach
    </select>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Jumlah Disalurkan</label>
        <input type="number" name="jumlah_disalurkan" min="1" class="form-control"
            value="{{ old('jumlah_disalurkan', $penyaluran?->jumlah_disalurkan) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Petugas</label>
        <input type="text" name="petugas" class="form-control"
            value="{{ old('petugas', $penyaluran?->petugas) }}">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Tanggal Penyaluran</label>
        <input type="date" name="tanggal_penyaluran" class="form-control"
            value="{{ old('tanggal_penyaluran', $penyaluran?->tanggal_penyaluran?->format('Y-m-d')) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Jam Penyaluran</label>
        <input type="time" name="jam_penyaluran" class="form-control"
            value="{{ old('jam_penyaluran', $penyaluran?->jam_penyaluran) }}">
    </div>
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select" required>
        @foreach(['Dalam Proses', 'Selesai', 'Tertunda'] as $status)
            <option value="{{ $status }}" @selected(old('status', $penyaluran?->status ?? 'Dalam Proses') == $status)>{{ $status }}</option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label">Keterangan</label>
    <textarea name="keterangan" class="form-control">{{ old('keterangan', $penyaluran?->keterangan) }}</textarea>
</div>
