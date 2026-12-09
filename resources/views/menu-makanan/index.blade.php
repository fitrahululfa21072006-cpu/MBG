
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Menu Makanan - MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Data Menu Makanan</h2>
        <a href="{{ route('menu-makanan.create') }}" class="btn btn-success">+ Tambah Menu</a>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">Dashboard</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0 align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Kalori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th width="190">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($menuMakanans as $menu)
                    <tr>
                        <td>{{ $loop->iteration + ($menuMakanans->currentPage()-1)*$menuMakanans->perPage() }}</td>
                        <td>
                            @if($menu->gambar)
                                <img src="{{ asset('storage/'.$menu->gambar) }}" width="65" height="55" style="object-fit:cover">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $menu->nama_menu }}</td>
                        <td>{{ $menu->kategori ?? '-' }}</td>
                        <td>{{ $menu->kalori }} kkal</td>
                        <td>Rp{{ number_format($menu->harga, 0, ',', '.') }}</td>
                        <td>{{ $menu->status }}</td>
                        <td>
                            <a href="{{ route('menu-makanan.show', $menu->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('menu-makanan.edit', $menu->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('menu-makanan.destroy', $menu->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center">Belum ada data menu makanan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $menuMakanans->links('pagination::bootstrap-5') }}</div>
</div>
</body>
</html>

