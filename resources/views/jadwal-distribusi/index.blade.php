@'
@extends('layouts.app')

@section('content')
<style>
    .gallery-page {
        background: #f0f7f3;
        min-height: 100vh;
        padding: 30px;
        border-radius: 18px;
    }
    .gallery-header {
        background: linear-gradient(135deg, #064e3b, #059669);
        color: white;
        padding: 30px;
        border-radius: 18px;
        margin-bottom: 25px;
    }
    .gallery-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,.07);
        height: 100%;
    }
    .gallery-card img {
        width: 100%;
        height: 210px;
        object-fit: cover;
    }
    .gallery-info { padding: 16px; }
    .gallery-info h5 { color: #065f46; font-weight: 700; }
    .gold-text { color: #d4a017; }
    .gallery-form {
        background: white;
        padding: 22px;
        border-radius: 16px;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
    }
    @media(max-width:768px) {
        .gallery-page { padding: 15px; }
    }
</style>

<div class="gallery-page">
    <div class="gallery-header">
        <h2>Galeri Dokumentasi MBG</h2>
        <p class="mb-0">Dokumentasi kegiatan Makan Bergizi Gratis di sekolah.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @auth
    <div class="gallery-form">
        <h4 class="mb-3">Tambah Dokumentasi</h4>
        <form action="{{ route('dokumentasi.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Judul Dokumentasi</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Sekolah</label>
                    <select name="sekolah_id" class="form-select">
                        <option value="">Pilih Sekolah</option>
                        @foreach($sekolahs as $sekolah)
                            <option value="{{ $sekolah->id }}">{{ $sekolah->nama_sekolah }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">Pilih Kategori</option>
                        <option>Persiapan Makanan</option>
                        <option>Proses Memasak</option>
                        <option>Pengemasan</option>
                        <option>Distribusi</option>
                        <option>Penerimaan Makanan</option>
                        <option>Makan Bersama</option>
                        <option>Pemeriksaan Kualitas</option>
                        <option>Monitoring dan Evaluasi</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Foto Dokumentasi</label>
                    <input type="file" name="gambar" class="form-control" accept="image/*" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan" class="form-control" rows="2"></textarea>
                </div>
                <div class="col-12">
                    <button class="btn btn-success px-4">Simpan Dokumentasi</button>
                </div>
            </div>
        </form>
    </div>
    @endauth

    <form method="GET" action="{{ route('dokumentasi.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="cari" class="form-control"
                   placeholder="Cari dokumentasi..." value="{{ request('cari') }}">
        </div>
        <div class="col-md-4">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach(['Persiapan Makanan','Proses Memasak','Pengemasan','Distribusi','Penerimaan Makanan','Makan Bersama','Pemeriksaan Kualitas','Monitoring dan Evaluasi'] as $kategori)
                    <option value="{{ $kategori }}" @selected(request('kategori') == $kategori)>
                        {{ $kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100">Cari</button>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold text-success">Dokumentasi Kegiatan</h4>
        <span class="gold-text fw-semibold">{{ $dokumentasis->total() }} Foto</span>
    </div>

    <div class="row g-4">
        @forelse($dokumentasis as $item)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="gallery-card">
                    <a href="{{ asset('storage/'.$item->gambar) }}" target="_blank">
                        <img src="{{ asset('storage/'.$item->gambar) }}" alt="{{ $item->judul }}">
                    </a>
                    <div class="gallery-info">
                        <h5>{{ $item->judul }}</h5>
                        <span class="badge bg-success">{{ $item->kategori }}</span>
                        <p class="small text-muted mt-2 mb-1">
                            {{ $item->sekolah?->nama_sekolah ?? 'Sekolah tidak dipilih' }}
                        </p>
                        <p class="small text-muted mb-2">
                            {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                        </p>
                        <p class="small mb-2">{{ $item->keterangan }}</p>

                        @auth
                        <div class="d-flex gap-2">
                            <form action="{{ route('dokumentasi.destroy', $item->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus dokumentasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="gallery-form text-center py-5">
                    <h5 class="text-muted">Belum ada dokumentasi</h5>
                    <p class="text-muted mb-0">Foto kegiatan MBG akan ditampilkan di sini.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $dokumentasis->links() }}
    </div>
</div>
@endsection
'@ | Set-Content -Encoding UTF8 resources\views\dokumentasi\index.blade.php