
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Sekolah | MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width:850px">
        <div class="card-body p-4 p-md-5">
            <h3 class="fw-bold">Edit Data Sekolah</h3>
            <p class="text-muted">Perbarui informasi sekolah.</p>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sekolah.update', $sekolah) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nama Sekolah *</label>
                        <input name="nama_sekolah" class="form-control" value="{{ old('nama_sekolah', $sekolah->nama_sekolah) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">NPSN *</label>
                        <input name="npsn" class="form-control" value="{{ old('npsn', $sekolah->npsn) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat *</label>
                        <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $sekolah->alamat) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kecamatan *</label>
                        <input name="kecamatan" class="form-control" value="{{ old('kecamatan', $sekolah->kecamatan) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kabupaten *</label>
                        <input name="kabupaten" class="form-control" value="{{ old('kabupaten', $sekolah->kabupaten) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kepala Sekolah</label>
                        <input name="nama_kepala_sekolah" class="form-control" value="{{ old('nama_kepala_sekolah', $sekolah->nama_kepala_sekolah) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nomor Telepon</label>
                        <input name="no_telepon" class="form-control" value="{{ old('no_telepon', $sekolah->no_telepon) }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Jumlah Siswa *</label>
                        <input type="number" min="0" name="jumlah_siswa" class="form-control" value="{{ old('jumlah_siswa', $sekolah->jumlah_siswa) }}" required>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-success px-4">Simpan Perubahan</button>
                    <a href="{{ route('sekolah.index') }}" class="btn btn-outline-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>

