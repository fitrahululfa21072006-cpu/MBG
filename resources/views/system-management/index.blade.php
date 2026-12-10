<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Manajemen MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
    <style>
        :root{--green:#087448;--deep:#075c3c;--gold:#d5ad48;--mint:#eef7f2}
        body{background:var(--mint);color:#183b2c;font-family:system-ui,sans-serif}
        .page{max-width:1180px;margin:auto;padding:32px 20px}
        .hero{background:linear-gradient(120deg,var(--deep),#15915c);color:#fff;border-radius:22px;padding:30px;box-shadow:0 12px 30px #064e3b20}
        .stat,.panel,.module{background:#fff;border:0;border-radius:18px;box-shadow:0 8px 25px #123b2510}
        .stat{padding:20px;height:100%}.stat small{color:#718078}.stat h2{font-weight:800;color:var(--deep);margin:8px 0 0}
        .panel{padding:24px}.gold-line{height:4px;background:var(--gold);border-radius:5px}
        .module{padding:22px;height:100%;transition:.2s;border:1px solid #edf3ee}
        .module:hover{transform:translateY(-4px);box-shadow:0 14px 30px #123b2518}
        .module-icon{width:50px;height:50px;border-radius:15px;display:grid;place-items:center;background:#e5f4eb;color:var(--green);font-size:23px}
        .btn-emerald{background:var(--green);color:#fff}.btn-emerald:hover{background:var(--deep);color:#fff}
        .form-control,.form-select{border-radius:12px;padding:11px 14px;border-color:#dce8df}
        @media(max-width:600px){.page{padding:18px 12px}.hero{padding:22px}.panel{padding:17px}}
    </style>
</head>
<body>
<main class="page">
    <header class="hero mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="small text-uppercase opacity-75">Sistem Informasi Makan Bergizi Gratis</span>
                <h1 class="h2 fw-bold mt-2 mb-2">Pusat Manajemen MBG</h1>
                <p class="mb-0 opacity-75">Kelola seluruh data dan kegiatan program dalam satu tempat.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-light rounded-pill px-4"><i class="bi bi-house me-1"></i> Beranda</a>
        </div>
    </header>

    <section class="row g-3 mb-4">
        <div class="col-md-4"><div class="stat"><small><i class="bi bi-grid me-1"></i> Total Modul</small><h2>{{ $totalModul }}</h2></div></div>
        <div class="col-md-4"><div class="stat"><small><i class="bi bi-check-circle me-1"></i> Modul Aktif</small><h2>{{ $totalAktif }}</h2></div></div>
        <div class="col-md-4"><div class="stat"><small><i class="bi bi-collection me-1"></i> Kategori</small><h2>{{ $totalKategori }}</h2></div></div>
    </section>

    <section class="panel">
        <div class="gold-line mb-4"></div>
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
            <div><h2 class="h4 fw-bold mb-1">Daftar Modul Pengelolaan</h2><p class="text-secondary mb-0">Pilih fitur yang ingin dibuka atau dikelola.</p></div>
            <span class="badge rounded-pill text-bg-success">{{ $totalModul }} Modul</span>
        </div>

        <form method="GET" action="{{ route('system-management.index') }}" class="row g-2 mb-4">
            <div class="col-md-8"><input type="search" name="search" class="form-control" placeholder="Cari nama modul..." value="{{ request('search') }}"></div>
            <div class="col-md-4">
                <select name="kategori" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach(['Data Master','Operasional','Laporan'] as $itemKategori)
                        <option value="{{ $itemKategori }}" @selected(request('kategori') === $itemKategori)>{{ $itemKategori }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="row g-3">
            @forelse($filteredModules as $module)
                <div class="col-sm-6 col-lg-4">
                    <article class="module">
                        <div class="module-icon mb-3"><i class="bi {{ $module['icon'] }}"></i></div>
                        <span class="badge rounded-pill bg-success-subtle text-success mb-2">{{ $module['kategori'] }}</span>
                        <h3 class="h5 fw-bold">{{ $module['nama'] }}</h3>
                        <p class="text-secondary small">{{ $module['deskripsi'] }}</p>
                        <a href="{{ route($module['url']) }}" class="btn btn-emerald rounded-pill px-4">Buka Fitur <i class="bi bi-arrow-right ms-1"></i></a>
                    </article>
                </div>
            @empty
                <div class="col-12 text-center py-5"><i class="bi bi-search fs-1 text-secondary"></i><p class="mt-2 mb-0">Modul tidak ditemukan.</p></div>
            @endforelse
        </div>
    </section>
    <footer class="text-center text-secondary small py-4">© {{ date('Y') }} MBG Indonesia · Sistem Informasi Manajemen</footer>
</main>
</body>
</html>
