<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard UTS - Sayudha Tanjung</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        .sidebar { width: 250px; height: 100vh; position: fixed; background: #2c3e50; color: white; transition: 0.3s; }
        .main-content { margin-left: 250px; padding: 30px; transition: 0.3s; }
        .nav-link { color: #bdc3c7; margin: 10px 0; border-radius: 5px; }
        .nav-link:hover, .nav-link.active { background: #34495e; color: #1abc9c; }
        .stat-card { border: none; border-left: 5px solid #1abc9c; }
    </style>
</head>
<body>

    <div class="sidebar d-none d-md-block shadow">
        <div class="p-4 text-center">
            <h5 class="fw-bold text-white">SAYUDHA <span class="text-success">APP</span></h5>
            <hr class="bg-light">
        </div>
        <nav class="nav flex-column px-3">
            <a class="nav-link active" href="#"><i class="fas fa-home me-2"></i> Dashboard</a>
            <a class="nav-link" href="#"><i class="fas fa-box me-2"></i> Stok Bahan</a>
            <a class="nav-link text-danger mt-5" href="#"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-dark">Ringkasan Stok Bahan</h2>
            <div class="text-muted small">UTS Pemrograman Web - 2026</div>
        </div>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-3">
                    <div class="text-muted small uppercase fw-bold">Total Jenis Bahan</div>
                    <div class="h3 fw-bold">{{ $data->count() }} Item</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card shadow-sm p-3 border-primary" style="border-left: 5px solid #0d6efd;">
                    <div class="text-muted small uppercase fw-bold">Update Terakhir</div>
                    <div class="h3 fw-bold text-primary">{{ $data->last() ? $data->last()->nama_bahan : '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">Daftar Bahan Baku</h5>
                    <a href="{{ route('bahan-baku.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                        <i class="fas fa-plus me-2"></i>Tambah Data
                    </a>
                </div>
                
                <table class="table table-hover mt-3">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">No</th>
                            <th class="py-3">Nama Bahan</th>
                            <th class="py-3 text-center">Stok</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $item->nama_bahan }}</td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-light text-dark border p-2 px-3">
                                    {{ $item->stok }} Unit
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group shadow-sm">
                                    <button class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                                    <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>