<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Admin - Sistem Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary">Laporan Parkir</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-secondary">
            &larr; Kembali ke Operasional
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 text-muted">Filter Laporan</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.laporan') }}" method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label fw-bold">Dari Tanggal</label>
                        <input type="date" name="start_date" class="form-control" 
                               value="{{ request('start_date') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Sampai Tanggal</label>
                        <input type="date" name="end_date" class="form-control" 
                               value="{{ request('end_date') }}">
                    </div>

                    <div class="col-md-3">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                Terapkan Filter
                            </button>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="d-grid">
                            <a href="{{ route('admin.export', request()->query()) }}" class="btn btn-success">
                                Export ke CSV
                            </a>
                        </div>
                    </div>
                </div>
                
                @if(request('start_date') || request('end_date'))
                <div class="mt-2 text-end">
                    <a href="{{ route('admin.laporan') }}" class="text-decoration-none text-muted small">
                        Reset Filter
                    </a>
                </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>No</th>
                            <th>Waktu Masuk</th>
                            <th>Nomor Polisi</th>
                            <th>Kode Karcis</th>
                            <th>Waktu Keluar</th>
                            <th>Biaya</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $row)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>
                            <td class="text-center">{{ date('d-m-Y H:i', strtotime($row->entry_time)) }}</td>
                            <td class="fw-bold text-center">{{ $row->license_plate }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $row->unique_code }}</span>
                            </td>
                            <td class="text-center">
                                @if($row->exit_time)
                                    {{ date('d-m-Y H:i', strtotime($row->exit_time)) }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                Rp {{ number_format($row->cost, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                @if($row->status == 'parked')
                                    <span class="badge bg-warning text-dark">Sedang Parkir</span>
                                @else
                                    <span class="badge bg-success">Selesai</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <h5>Belum ada data transaksi parkir.</h5>
                                <p>Silakan input data di halaman operasional.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>