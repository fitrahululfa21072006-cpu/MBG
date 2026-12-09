
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Penyaluran MBG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h2 class="fw-bold">Data Penyaluran MBG</h2>
        <a href="{{ route('penyaluran.create') }}" class="btn btn-success">
            + Tambah Penyaluran
        </a>
    </div>

    <a href="{{ route('dashboard') }}" class="btn btn-secondary mb-3">
        Dashboard
    </a>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- FILTER STATUS -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('penyaluran.index') }}" method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-md-5">
                        <label class="form-label fw-bold">
                            Filter Status Penyaluran
                        </label>

                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="Dalam Proses" {{ ($status ?? '') == 'Dalam Proses' ? 'selected' : '' }}>
                                Dalam Proses
                            </option>
                            <option value="Selesai" {{ ($status ?? '') == 'Selesai' ? 'selected' : '' }}>
                                Selesai
                            </option>
                            <option value="Tertunda" {{ ($status ?? '') == 'Tertunda' ? 'selected' : '' }}>
                                Tertunda
                            </option>
                        </select>
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-success">
                            Filter
                        </button>

                        <a href="{{ route('penyaluran.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- TABEL PENYALURAN -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-success text-white py-3">
            <h5 class="mb-0">Daftar Penyaluran Makan Bergizi Gratis</h5>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Sekolah</th>
                        <th>Menu</th>
                        <th>Tanggal</th>
                        <th>Jumlah Porsi</th>
                        <th>Petugas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($penyalurans as $item)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($penyalurans->currentPage()-1)*$penyalurans->perPage() }}
                        </td>

                        <td>
                            {{ $item->jadwalDistribusi->sekolah->nama_sekolah ?? '-' }}
                        </td>

                        <td>
                            {{ $item->jadwalDistribusi->menuMakanan->nama_menu ?? '-' }}
                        </td>

                        <td>
                            {{ $item->tanggal_penyaluran ? $item->tanggal_penyaluran->format('d-m-Y') : '-' }}
                        </td>

                        <td>
                            {{ number_format($item->jumlah_disalurkan) }}
                        </td>

                        <td>{{ $item->petugas ?? '-' }}</td>

                        <td>
                            @if($item->status == 'Selesai')
                                <span class="badge bg-success px-3 py-2">
                                    Selesai
                                </span>
                            @elseif($item->status == 'Dalam Proses')
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    Dalam Proses
                                </span>
                            @elseif($item->status == 'Tertunda')
                                <span class="badge bg-danger px-3 py-2">
                                    Tertunda
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ $item->status }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('penyaluran.show', $item->id) }}"
                                   class="btn btn-info btn-sm">
                                    Detail
                                </a>

                                <a href="{{ route('penyaluran.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                <form action="{{ route('penyaluran.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus data penyaluran ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">
                            Tidak ada data penyaluran untuk status yang dipilih.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $penyalurans->links('pagination::bootstrap-5') }}
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

