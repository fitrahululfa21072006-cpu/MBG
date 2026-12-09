
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Menu - MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-4">Tambah Menu Makanan</h3>

            <form action="{{ route('menu-makanan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('menu-makanan.form')
                <button class="btn btn-success">Simpan</button>
                <a href="{{ route('menu-makanan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>

