<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Parkir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">Sistem Parkir</h1>

    @if(session('success'))
        <div class="alert alert-success fw-bold text-center">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger fw-bold text-center">
            {{ session('error') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Kendaraan Masuk</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('parkir.masuk') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nomor Polisi</label>
                            <input type="text" name="license_plate" class="form-control" placeholder="Contoh: B 1234 ABC" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Cetak Karcis Masuk</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-3">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Kendaraan Keluar</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('parkir.keluar') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Kode Unik Karcis</label>
                            <input type="text" name="unique_code" class="form-control" placeholder="Masukkan Kode Karcis" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Hitung Biaya & Keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('admin.laporan') }}" class="btn btn-secondary btn-sm">Ke Halaman Admin (Laporan)</a>
    </div>
</div>

</body>
</html>