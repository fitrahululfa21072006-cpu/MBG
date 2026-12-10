
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Detail Penerima MBG</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
<div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width:800px">
<div class="card-body p-4 p-md-5">
<h3 class="fw-bold">Detail Penerima MBG</h3>
<p class="text-muted">Informasi lengkap penerima manfaat.</p>
<table class="table table-bordered align-middle">
<tr><th>Nama</th><td>{{ $penerima->nama_penerima }}</td></tr>
<tr><th>NISN</th><td>{{ $penerima->nisn ?? '-' }}</td></tr>
<tr><th>Sekolah</th><td>{{ $penerima->sekolah->nama_sekolah ?? '-' }}</td></tr>
<tr><th>Kelas</th><td>{{ $penerima->kelas }}</td></tr>
<tr><th>Jenis Kelamin</th><td>{{ $penerima->jenis_kelamin }}</td></tr>
<tr><th>Tanggal Lahir</th><td>{{ $penerima->tanggal_lahir?->format('d-m-Y') ?? '-' }}</td></tr>
<tr><th>Status</th><td>{{ $penerima->status }}</td></tr>
</table>
<a href="{{ route('penerima.index') }}" class="btn btn-secondary">Kembali</a>
<a href="{{ route('penerima.edit',$penerima) }}" class="btn btn-warning">Edit</a>
</div>
</div>
</div>
</body>
</html>

