
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Penyaluran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card"><div class="card-body">
        <h3>Detail Penyaluran MBG</h3>
        <table class="table table-bordered">
            <tr><th>Sekolah</th><td>{{ $penyaluran->jadwalDistribusi->sekolah->nama_sekolah }}</td></tr>
            <tr><th>Menu</th><td>{{ $penyaluran->jadwalDistribusi->menuMakanan->nama_menu }}</td></tr>
            <tr><th>Jumlah Disalurkan</th><td>{{ $penyaluran->jumlah_disalurkan }}</td></tr>
            <tr><th>Tanggal</th><td>{{ $penyaluran->tanggal_penyaluran->format('d-m-Y') }}</td></tr>
            <tr><th>Jam</th><td>{{ $penyaluran->jam_penyaluran ?? '-' }}</td></tr>
            <tr><th>Petugas</th><td>{{ $penyaluran->petugas ?? '-' }}</td></tr>
            <tr><th>Status</th><td>{{ $penyaluran->status }}</td></tr>
            <tr><th>Keterangan</th><td>{{ $penyaluran->keterangan ?? '-' }}</td></tr>
        </table>
        <a href="{{ route('penyaluran.index') }}" class="btn btn-secondary">Kembali</a>
    </div></div>
</div>
</body>
</html>

