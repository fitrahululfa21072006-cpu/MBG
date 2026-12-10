
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Sekolah | MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width:800px">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold mb-1">Detail Sekolah</h3>
            <p class="text-muted mb-4">Informasi lengkap sekolah penerima MBG.</p>

            <table class="table table-bordered align-middle">
                <tr><th>Nama Sekolah</th><td>{{ $sekolah->nama_sekolah }}</td></tr>
                <tr><th>NPSN</th><td>{{ $sekolah->npsn }}</td></tr>
                <tr><th>Alamat</th><td>{{ $sekolah->alamat }}</td></tr>
                <tr><th>Kecamatan</th><td>{{ $sekolah->kecamatan }}</td></tr>
                <tr><th>Kabupaten</th><td>{{ $sekolah->kabupaten }}</td></tr>
                <tr><th>Kepala Sekolah</th><td>{{ $sekolah->nama_kepala_sekolah ?? '-' }}</td></tr>
                <tr><th>Nomor Telepon</th><td>{{ $sekolah->no_telepon ?? '-' }}</td></tr>
                <tr><th>Jumlah Siswa</th><td>{{ number_format($sekolah->jumlah_siswa) }}</td></tr>
            </table>

            <a href="{{ route('sekolah.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('sekolah.edit', $sekolah) }}" class="btn btn-warning">Edit Data</a>
        </div>
    </div>
</div>

</body>
</html>

