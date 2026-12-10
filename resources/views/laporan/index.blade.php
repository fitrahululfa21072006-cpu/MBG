
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .container {
                max-width: 100% !important;
                padding: 10px !important;
            }

            .card {
                box-shadow: none !important;
            }
        }
    </style>
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- Judul Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Laporan Penyaluran MBG</h2>

        <a href="{{ route('dashboard') }}" class="btn btn-secondary no-print">
            Dashboard
        </a>
    </div>

    <!-- Form Filter -->
    <form method="GET" action="{{ route('laporan.index') }}"
        class="card card-body mb-4 no-print">

        <div class="row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>

                <input
                    type="date"
                    name="tanggal_mulai"
                    class="form-control"
                    value="{{ request('tanggal_mulai') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Tanggal Selesai</label>

                <input
                    type="date"
                    name="tanggal_selesai"
                    class="form-control"
                    value="{{ request('tanggal_selesai') }}">
            </div>

            <div class="col-md-3">
                <label class="form-label">Status</label>

                <select name="status" class="form-select">
                    <option value="">Semua Status</option>

                    @foreach(['Dalam Proses', 'Selesai', 'Tertunda'] as $status)
                        <option value="{{ $status }}"
                            @selected(request('status') == $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    Filter
                </button>

                <a href="{{ route('laporan.index') }}"
                    class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>

    <!-- Statistik Utama -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Total Data Penyaluran
                    </p>

                    <h3>{{ $totalData }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Total Porsi Disalurkan
                    </p>

                    <h3>{{ number_format($totalPorsi) }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Penyaluran Selesai
                    </p>

                    <h3>{{ $selesai }}</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Rekapitulasi Status -->
    <h5 class="mb-3">Rekapitulasi Status Penyaluran</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-warning border-4">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Dalam Proses
                    </p>

                    <h3 class="text-warning">
                        {{ $dalamProses }}
                    </h3>

                    <small class="text-muted">
                        Penyaluran sedang berlangsung
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-success border-4">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Selesai
                    </p>

                    <h3 class="text-success">
                        {{ $selesai }}
                    </h3>

                    <small class="text-muted">
                        Penyaluran telah selesai
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm border-start border-danger border-4">
                <div class="card-body">
                    <p class="text-muted mb-1">
                        Tertunda
                    </p>

                    <h3 class="text-danger">
                        {{ $tertunda }}
                    </h3>

                    <small class="text-muted">
                        Penyaluran belum terlaksana
                    </small>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel Laporan -->
    <div class="card shadow-sm">

        <div class="card-header bg-success text-white">
            Rekapitulasi Penyaluran
        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover mb-0">

                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Sekolah</th>
                        <th>Menu Makanan</th>
                        <th>Tanggal</th>
                        <th>Jumlah Porsi</th>
                        <th>Petugas</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($penyalurans as $item)

                        <tr>
                            <td>
                                {{ $loop->iteration + ($penyalurans->currentPage()-1)*$penyalurans->perPage() }}
                            </td>

                            <td>
                                {{ $item->jadwalDistribusi->sekolah->nama_sekolah }}
                            </td>

                            <td>
                                {{ $item->jadwalDistribusi->menuMakanan->nama_menu }}
                            </td>

                            <td>
                                {{ $item->tanggal_penyaluran->format('d-m-Y') }}
                            </td>

                            <td>
                                {{ number_format($item->jumlah_disalurkan) }}
                            </td>

                            <td>
                                {{ $item->petugas ?? '-' }}
                            </td>

                            <td>
                                @if($item->status == 'Selesai')

                                    <span class="badge bg-success">
                                        Selesai
                                    </span>

                                @elseif($item->status == 'Dalam Proses')

                                    <span class="badge bg-warning text-dark">
                                        Dalam Proses
                                    </span>

                                @else

                                    <span class="badge bg-danger">
                                        Tertunda
                                    </span>

                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-4">
                                Tidak ada data penyaluran untuk filter tersebut.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-3 no-print">
        {{ $penyalurans->links('pagination::bootstrap-5') }}
    </div>

    <!-- Tombol Cetak -->
    <button onclick="window.print()"
        class="btn btn-success mt-3 no-print">
        Cetak Laporan
    </button>

</div>

</body>
</html>

