
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Menu - MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-4">Detail Menu Makanan</h3>

            @if($menuMakanan->gambar)
                <img src="{{ asset('storage/'.$menuMakanan->gambar) }}" class="mb-3 rounded" width="200">
            @endif

            <table class="table table-bordered">
                <tr><th>Nama Menu</th><td>{{ $menuMakanan->nama_menu }}</td></tr>
                <tr><th>Kategori</th><td>{{ $menuMakanan->kategori ?? '-' }}</td></tr>
                <tr><th>Deskripsi</th><td>{{ $menuMakanan->deskripsi ?? '-' }}</td></tr>
                <tr><th>Komposisi</th><td>{{ $menuMakanan->komposisi ?? '-' }}</td></tr>
                <tr><th>Kalori</th><td>{{ $menuMakanan->kalori }} kkal</td></tr>
                <tr><th>Harga</th><td>Rp{{ number_format($menuMakanan->harga, 0, ',', '.') }}</td></tr>
                <tr><th>Tanggal</th><td>{{ $menuMakanan->tanggal_menu?->format('d-m-Y') ?? '-' }}</td></tr>
                <tr><th>Status</th><td>{{ $menuMakanan->status }}</td></tr>
            </table>

            <a href="{{ route('menu-makanan.edit', $menuMakanan->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('menu-makanan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>

