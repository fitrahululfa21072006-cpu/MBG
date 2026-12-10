
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Dokumentasi | MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --emerald: #087653;
            --dark: #064e3b;
            --gold: #d6ad55;
            --light: #f0f7f3;
            --text: #263b32;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f3f8f5;
            color: var(--text);
            font-family: 'Plus Jakarta Sans', 'DM Sans', sans-serif;
            min-height: 100vh;
        }

        .gallery-page {
            max-width: 1450px;
            margin: auto;
            padding: 30px;
        }

        /* HEADER */
        .gallery-header {
            position: relative;
            overflow: hidden;
            background: linear-gradient(120deg, #064e3b, #087653, #10a477);
            color: white;
            padding: 38px;
            border-radius: 22px;
            margin-bottom: 28px;
            box-shadow: 0 12px 30px rgba(6, 78, 59, .15);
        }

        .gallery-header::after {
            content: "";
            position: absolute;
            width: 230px;
            height: 230px;
            border: 35px solid rgba(255,255,255,.08);
            border-radius: 50%;
            right: -55px;
            top: -95px;
        }

        .gallery-header h2 {
            font-size: 28px;
            font-weight: 800;
            position: relative;
            z-index: 1;
        }

        .gallery-header p {
            color: rgba(255,255,255,.85);
            position: relative;
            z-index: 1;
        }

        .header-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.15);
            border-radius: 15px;
            font-size: 25px;
            margin-right: 10px;
        }

        /* FORM */
        .gallery-form {
            background: white;
            padding: 26px;
            border-radius: 20px;
            margin-bottom: 28px;
            box-shadow: 0 5px 22px rgba(0,0,0,.045);
            border: 1px solid #e6eee9;
        }

        .section-title {
            color: var(--dark);
            font-weight: 800;
        }

        .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #42574c;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #dce8e0;
            padding: 11px 13px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--emerald);
            box-shadow: 0 0 0 .2rem rgba(8,118,83,.10);
        }

        .upload-help {
            color: #84948b;
            font-size: 11px;
            margin-top: 7px;
        }

        .btn-success {
            background: var(--emerald);
            border-color: var(--emerald);
            border-radius: 10px;
            font-weight: 700;
            padding: 10px 20px;
        }

        .btn-success:hover {
            background: var(--dark);
            border-color: var(--dark);
        }

        /* SEARCH */
        .search-panel {
            background: white;
            border: 1px solid #e6eee9;
            padding: 17px;
            border-radius: 16px;
            margin-bottom: 28px;
        }

        /* GALLERY CARD */
        .gallery-card {
            background: white;
            border-radius: 17px;
            overflow: hidden;
            height: 100%;
            border: 1px solid #e8eee9;
            box-shadow: 0 5px 18px rgba(0,0,0,.045);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(0,0,0,.09);
        }

        .media-wrapper {
            width: 100%;
            height: 220px;
            position: relative;
            overflow: hidden;
            background: #e9f1ec;
        }

        .media-wrapper img,
        .media-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .media-wrapper video {
            background: #111;
        }

        .media-label {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            background: rgba(6,78,59,.9);
            color: white;
            padding: 6px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
        }

        .gallery-info {
            padding: 19px;
        }

        .gallery-info h5 {
            color: var(--dark);
            font-size: 15px;
            font-weight: 800;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .category-badge {
            display: inline-block;
            background: #e7f5ed;
            color: #087653;
            padding: 6px 11px;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
        }

        .info-line {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            font-size: 11px;
            color: #75847b;
            margin-top: 11px;
        }

        .info-line i {
            color: var(--emerald);
            font-size: 14px;
        }

        .description {
            font-size: 12px;
            line-height: 1.8;
            color: #63736a;
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid #edf1ee;
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .delete-area {
            border-top: 1px solid #edf1ee;
            padding-top: 13px;
            margin-top: 14px;
        }

        .gold-text {
            color: #b88b2e;
            font-size: 13px;
        }

        .empty-state {
            background: white;
            border: 1px dashed #cbdcd0;
            border-radius: 18px;
            padding: 55px 20px;
        }

        .empty-state i {
            font-size: 48px;
            color: #a9bdb0;
        }

        .alert {
            border-radius: 12px;
        }

        .pagination {
            justify-content: center;
        }

        .page-link {
            color: var(--emerald);
            border-radius: 8px !important;
            margin: 0 3px;
        }

        .page-item.active .page-link {
            background: var(--emerald);
            border-color: var(--emerald);
        }

        @media(max-width:768px) {
            .gallery-page {
                padding: 15px;
            }

            .gallery-header {
                padding: 25px 20px;
            }

            .gallery-header h2 {
                font-size: 21px;
            }

            .gallery-form {
                padding: 19px;
            }

            .media-wrapper {
                height: 230px;
            }
        }
    </style>
</head>

<body>

<div class="gallery-page">

    <!-- HEADER -->
    <div class="gallery-header">
        <h2>
            <span class="header-icon">
                <i class="bi bi-images"></i>
            </span>
            Galeri Dokumentasi MBG
        </h2>
        <p class="mb-0 mt-2">
            Dokumentasi kegiatan Makan Bergizi Gratis di sekolah.
        </p>
    </div>

    <!-- PESAN BERHASIL -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- PESAN ERROR -->
    @if($errors->any())
        <div class="alert alert-danger">
            <strong><i class="bi bi-exclamation-circle me-2"></i>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH DOKUMENTASI -->
    @auth
    <div class="gallery-form">

        <h4 class="section-title mb-4">
            <i class="bi bi-cloud-arrow-up me-2"></i>
            Tambah Dokumentasi
        </h4>

        <form action="{{ route('dokumentasi.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label">Judul Dokumentasi</label>
                    <input type="text"
                           name="judul"
                           class="form-control"
                           value="{{ old('judul') }}"
                           placeholder="Contoh: Siswa Menikmati Makan Bergizi Gratis"
                           required>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Sekolah</label>
                    <select name="sekolah_id" class="form-select">
                        <option value="">Pilih Sekolah</option>

                        @foreach($sekolahs as $sekolah)
                            <option value="{{ $sekolah->id }}"
                                @selected(old('sekolah_id') == $sekolah->id)>
                                {{ $sekolah->nama_sekolah }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select" required>
                        <option value="">Pilih Kategori</option>

                        @foreach([
                            'Persiapan Makanan',
                            'Proses Memasak',
                            'Pengemasan',
                            'Distribusi',
                            'Penerimaan Makanan',
                            'Makan Bersama',
                            'Pemeriksaan Kualitas',
                            'Monitoring dan Evaluasi'
                        ] as $kategori)

                            <option value="{{ $kategori }}"
                                @selected(old('kategori') == $kategori)>
                                {{ $kategori }}
                            </option>

                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Tanggal Kegiatan</label>
                    <input type="date"
                           name="tanggal"
                           class="form-control"
                           value="{{ old('tanggal') }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Foto / Video Dokumentasi</label>
                    <input type="file"
                           name="media[]"
                           class="form-control"
                           accept="image/jpeg,image/png,image/webp,video/mp4"
                           multiple
                           required>

                    <div class="upload-help">
                        <i class="bi bi-info-circle me-1"></i>
                        Bisa memilih beberapa foto sekaligus atau video MP4.
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label">Keterangan</label>
                    <textarea name="keterangan"
                              class="form-control"
                              rows="3"
                              placeholder="Tuliskan keterangan kegiatan dokumentasi...">{{ old('keterangan') }}</textarea>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save me-2"></i>
                        Simpan Dokumentasi
                    </button>
                </div>

            </div>
        </form>
    </div>
    @endauth

    <!-- PENCARIAN DAN FILTER -->
    <form method="GET"
          action="{{ route('dokumentasi.index') }}"
          class="search-panel">

        <div class="row g-2">

            <div class="col-md-6">
                <input type="text"
                       name="cari"
                       class="form-control"
                       placeholder="Cari judul atau dokumentasi..."
                       value="{{ request('cari') }}">
            </div>

            <div class="col-md-4">
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>

                    @foreach([
                        'Persiapan Makanan',
                        'Proses Memasak',
                        'Pengemasan',
                        'Distribusi',
                        'Penerimaan Makanan',
                        'Makan Bersama',
                        'Pemeriksaan Kualitas',
                        'Monitoring dan Evaluasi'
                    ] as $kategori)

                        <option value="{{ $kategori }}"
                            @selected(request('kategori') == $kategori)>
                            {{ $kategori }}
                        </option>

                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-search me-1"></i>
                    Cari
                </button>
            </div>

        </div>
    </form>

    <!-- JUDUL GALERI -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h4 class="section-title mb-1">
                <i class="bi bi-camera-fill me-2"></i>
                Dokumentasi Kegiatan
            </h4>
            <small class="text-muted">
                Kumpulan foto dan video kegiatan program MBG.
            </small>
        </div>

        <span class="gold-text fw-bold">
            <i class="bi bi-collection me-1"></i>
            {{ $dokumentasis->total() }} Dokumentasi
        </span>

    </div>

    <!-- DAFTAR GALERI -->
    <div class="row g-4">

        @forelse($dokumentasis as $item)

            @php
                $ekstensi = strtolower(
                    pathinfo($item->gambar ?? '', PATHINFO_EXTENSION)
                );

                $urlMedia = $item->gambar
                    ? asset('storage/' . ltrim($item->gambar, '/'))
                    : null;

                $isVideo = $ekstensi === 'mp4';
            @endphp

            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">

                <div class="gallery-card">

                    <!-- FOTO ATAU VIDEO -->
                    <div class="media-wrapper">

                        @if($urlMedia && $isVideo)

                            <span class="media-label">
                                <i class="bi bi-play-circle me-1"></i>
                                VIDEO
                            </span>

                            <video controls preload="metadata">
                                <source src="{{ $urlMedia }}" type="video/mp4">
                                Browser Anda tidak mendukung pemutaran video.
                            </video>

                        @elseif($urlMedia)

                            <span class="media-label">
                                <i class="bi bi-image me-1"></i>
                                FOTO
                            </span>

                            <a href="{{ $urlMedia }}"
                               target="_blank"
                               rel="noopener noreferrer">

                                <img src="{{ $urlMedia }}"
                                     alt="{{ $item->judul }}"
                                     loading="lazy">

                            </a>

                        @else

                            <div class="d-flex flex-column justify-content-center align-items-center h-100 text-muted">
                                <i class="bi bi-image fs-1"></i>
                                <small>File tidak tersedia</small>
                            </div>

                        @endif

                    </div>

                    <!-- INFORMASI DOKUMENTASI -->
                    <div class="gallery-info">

                        <h5>{{ $item->judul }}</h5>

                        <span class="category-badge">
                            <i class="bi bi-tag-fill me-1"></i>
                            {{ $item->kategori ?: 'Tanpa kategori' }}
                        </span>

                        <div class="info-line">
                            <i class="bi bi-building"></i>
                            <span>
                                {{ $item->sekolah?->nama_sekolah ?? 'Sekolah tidak dipilih' }}
                            </span>
                        </div>

                        <div class="info-line">
                            <i class="bi bi-calendar-event"></i>
                            <span>
                                @if($item->tanggal)
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}
                                @else
                                    Tanggal tidak tersedia
                                @endif
                            </span>
                        </div>

                        @if($item->keterangan)
                            <div class="description">
                                {{ $item->keterangan }}
                            </div>
                        @endif

                        <!-- TOMBOL HAPUS -->
                        @auth
                            <div class="delete-area">

                                <form action="{{ route('dokumentasi.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus dokumentasi ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger w-100">
                                        <i class="bi bi-trash3 me-1"></i>
                                        Hapus Dokumentasi
                                    </button>

                                </form>

                            </div>
                        @endauth

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="empty-state text-center">
                    <i class="bi bi-images"></i>

                    <h5 class="fw-bold text-secondary mt-3">
                        Belum Ada Dokumentasi
                    </h5>

                    <p class="text-muted mb-0">
                        Foto dan video kegiatan MBG akan ditampilkan di sini.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $dokumentasis->appends(request()->query())->links() }}
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
