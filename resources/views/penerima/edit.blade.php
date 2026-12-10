
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Penerima MBG</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
<div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width:850px">
<div class="card-body p-4 p-md-5">
<h3 class="fw-bold">Edit Penerima MBG</h3>
<p class="text-muted">Perbarui informasi penerima manfaat.</p>

@if($errors->any())
<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<form action="{{ route('penerima.update',$penerima) }}" method="POST">
@csrf
@method('PUT')
<div class="row g-3">
<div class="col-12">
<label class="form-label">Sekolah *</label>
<select name="sekolah_id" class="form-select" required>
@foreach($sekolahs as $sekolah)
<option value="{{ $sekolah->id }}" @selected(old('sekolah_id',$penerima->sekolah_id) == $sekolah->id)>{{ $sekolah->nama_sekolah }}</option>
@endforeach
</select>
</div>
<div class="col-md-6">
<label class="form-label">Nama Penerima *</label>
<input name="nama_penerima" class="form-control" value="{{ old('nama_penerima',$penerima->nama_penerima) }}" required>
</div>
<div class="col-md-6">
<label class="form-label">NISN</label>
<input name="nisn" class="form-control" value="{{ old('nisn',$penerima->nisn) }}">
</div>
<div class="col-md-6">
<label class="form-label">Kelas *</label>
<input name="kelas" class="form-control" value="{{ old('kelas',$penerima->kelas) }}" required>
</div>
<div class="col-md-6">
<label class="form-label">Jenis Kelamin *</label>
<select name="jenis_kelamin" class="form-select" required>
<option value="Laki-laki" @selected(old('jenis_kelamin',$penerima->jenis_kelamin) == 'Laki-laki')>Laki-laki</option>
<option value="Perempuan" @selected(old('jenis_kelamin',$penerima->jenis_kelamin) == 'Perempuan')>Perempuan</option>
</select>
</div>
<div class="col-md-6">
<label class="form-label">Tanggal Lahir</label>
<input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir',optional($penerima->tanggal_lahir)->format('Y-m-d')) }}">
</div>
<div class="col-md-6">
<label class="form-label">Status *</label>
<select name="status" class="form-select" required>
<option value="Aktif" @selected(old('status',$penerima->status) == 'Aktif')>Aktif</option>
<option value="Tidak Aktif" @selected(old('status',$penerima->status) == 'Tidak Aktif')>Tidak Aktif</option>
</select>
</div>
</div>
<div class="mt-4 d-flex gap-2">
<button class="btn btn-success">Simpan Perubahan</button>
<a href="{{ route('penerima.index') }}" class="btn btn-outline-secondary">Kembali</a>
</div>
</form>
</div>
</div>
</div>
</body>
</html>

