
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3>Edit Jadwal Distribusi</h3>
            <form action="{{ route('jadwal-distribusi.update', $jadwalDistribusi->id) }}" method="POST">
                @csrf @method('PUT')
                @include('jadwal-distribusi.form')
                <button class="btn btn-success">Perbarui</button>
                <a href="{{ route('jadwal-distribusi.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>

