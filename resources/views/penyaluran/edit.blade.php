
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Penyaluran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="card shadow-sm"><div class="card-body p-4">
        <h3>Edit Penyaluran MBG</h3>
        <form action="{{ route('penyaluran.update', $penyaluran->id) }}" method="POST">
            @csrf @method('PUT')
            @include('penyaluran.form')
            <button class="btn btn-success">Perbarui</button>
            <a href="{{ route('penyaluran.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div></div>
</div>
</body>
</html>

