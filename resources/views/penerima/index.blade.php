
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Penerima MBG</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mbg-premium.css') }}">

    <style>
        body {
            background: #f2f7f3 !important;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-content {
            padding: 35px;
            min-height: 100vh;
        }

        .page-title {
            color: #064e3b;
            font-weight: 800;
        }

        .page-subtitle {
            color: #718078;
        }

        .stat-card {
            border: 0;
            border-radius: 18px;
            padding: 22px;
            background: white;
            box-shadow: 0 8px 25px rgba(15,65,45,.06);
            height: 100%;
            transition: .3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(15,65,45,.12);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            font-size: 22px;
            background: #e5f4eb;
            color: #087653;
        }

        .stat-number {
            color: #064e3b;
            font-size: 27px;
            font-weight: 800;
        }

        .stat-label {
            color: #77857d;
            font-size: 13px;
        }

        .content-card {
            background: white;
            border: 0;
            border-radius: 20px;
            box-shadow: 0 8px 28px rgba(15,65,45,.06);
            overflow: hidden;
        }

        .table thead th {
            background: #eaf4ed;
            color: #35614d;
            font-size: 12px;
            padding: 16px 12px;
            white-space: nowrap;
            border: none;
        }

        .table tbody td {
            padding: 15px 12px;
            vertical-align: middle;
            font-size: 13px;
        }

        .table tbody tr:hover {
            background: #f5faf6;
        }

        .filter-label {
            font-size: 12px;
            font-weight: 700;
            color: #52675b;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 11px 13px;
            border-color: #dce8df;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #0b8b62;
            box-shadow: 0 0 0 .2rem rgba(11,139,98,.12);
        }

        .action-btn {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
        }

        .btn-success {
            background: #087653;
            border-color: #087653;
        }

        .btn-success:hover {
            background: #065f46;
            border-color: #065f46;
        }

        .section-heading {
            color: #064e3b;
            font-weight: 800;
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="main-content">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="page-title mb-1">
                <i class="bi bi-people-fill me-2"></i>
                Data Penerima MBG
            </h2>
            <p class="page-subtitle mb-0">
                Kelola informasi penerima manfaat Program Makan Bergizi Gratis
            </p>
        </div>

        <a href="{{ route('penerima.create') }}" class="btn btn-success px-4 py-2">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Penerima
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Total Penerima</div>
                        <div class="stat-number">
                            {{ $totalPenerima }}
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Penerima Aktif</div>
                        <div class="stat-number">
                            {{ $totalAktif }}
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="stat-label">Penerima Tidak Aktif</div>
                        <div class="stat-number">
                            {{ $totalTidakAktif }}
                        </div>
                    </div>
                    <div class="stat-icon">
                        <i class="bi bi-person-dash-fill"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL DATA --}}
    <div class="content-card">
        <div class="card-body p-4">

            <div class="mb-4">
                <h5 class="section-heading mb-1">
                    Daftar Penerima
                </h5>
                <small class="text-muted">
                    Informasi lengkap penerima manfaat MBG
                </small>
            </div>

            {{-- PENCARIAN DAN FILTER --}}
            <form action="{{ route('penerima.index') }}" method="GET"
                  class="row g-3 mb-4">

                <div class="col-lg-6">
                    <label class="filter-label">Pencarian</label>

                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Cari nama atau NISN..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="col-lg-3">
                    <label class="filter-label">Status Penerima</label>

                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>

                        <option value="Aktif"
                            {{ request('status') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

                <div class="col-lg-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-success flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('penerima.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Penerima</th>
                            <th>NISN</th>
                            <th>Sekolah</th>
                            <th>Kelas</th>
                            <th>Jenis Kelamin</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($penerimas as $penerima)

                            <tr>
                                <td>
                                    {{ $penerimas->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $penerima->nama_penerima }}
                                </td>

                                <td>
                                    {{ $penerima->nisn ?? '-' }}
                                </td>

                                <td>
                                    {{ $penerima->sekolah->nama_sekolah ?? '-' }}
                                </td>

                                <td>
                                    {{ $penerima->kelas }}
                                </td>

                                <td>
                                    {{ $penerima->jenis_kelamin }}
                                </td>

                                <td>
                                    <span class="badge rounded-pill
                                        {{ $penerima->status == 'Aktif'
                                            ? 'text-bg-success'
                                            : 'text-bg-secondary' }}">
                                        {{ $penerima->status }}
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-1">

                                        <a href="{{ route('penerima.show', $penerima) }}"
                                           class="btn btn-info btn-sm text-white action-btn"
                                           title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        <a href="{{ route('penerima.edit', $penerima) }}"
                                           class="btn btn-warning btn-sm action-btn"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('penerima.destroy', $penerima) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data penerima ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm action-btn"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Data penerima belum tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $penerimas->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
