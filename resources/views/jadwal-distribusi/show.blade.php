
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Jadwal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card"><div class="card-body">
        <h3>Detail Jadwal Distribusi</h3>
        <table class="table table-bordered">
            <tr><th>Sekolah</th><td>{{ $jadwalDistribusi->sekolah->nama_sekolah }}</td></tr>
            <tr><th>Menu</th><td>{{ $jadwalDistribusi->menuMakanan->nama_menu }}</td></tr>
            <tr><th>Tanggal</th><td>{{ $jadwalDistribusi->tanggal_distribusi->format('d-m-Y') }}</td></tr>
            <tr><th>Jam</th><td>{{ $jadwalDistribusi->jam_distribusi ?? '-' }}</td></tr>
            <tr><th>Jumlah Porsi</th><td>{{ $jadwalDistribusi->jumlah_porsi }}</td></tr>
            <tr><th>Status</th><td>{{ $jadwalDistribusi->status }}</td></tr>
            <tr><th>Keterangan</th><td>{{ $jadwalDistribusi->keterangan ?? '-' }}</td></tr>
        </table>
        <a href="{{ route('jadwal-distribusi.index') }}" class="btn btn-secondary">Kembali</a>
    </div></div>
</div>
</body>
</html>

