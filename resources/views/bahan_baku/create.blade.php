<!DOCTYPE html>
<html>
<head>
    <title>Input Bahan Baku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }</style>
</head>
<body class="d-flex align-items-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-0 shadow-lg rounded-4 p-4">
                    <h3 class="fw-bold mb-4">Input Data Baru</h3>
                    <form action="{{ route('bahan-baku.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted">Nama Bahan Baku</label>
                            <input type="text" name="nama_bahan" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Contoh: Biji Kopi" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted">Jumlah Unit (Stok)</label>
                            <input type="number" name="stok" class="form-control form-control-lg bg-light border-0 shadow-sm" placeholder="Contoh: 100" required>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg rounded-pill shadow">Simpan ke Database</button>
                            <a href="{{ route('bahan-baku.index') }}" class="btn btn-link text-muted mt-2">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>