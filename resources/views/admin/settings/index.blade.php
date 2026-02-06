<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan - CoffeHub Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #fff; font-family: 'Poppins', sans-serif; }
        .sidebar { min-height: 100vh; background-color: #1e1e1e; padding: 20px; position: fixed; width: 16.6%; }
        .nav-link { color: #aaa; border-radius: 10px; margin-bottom: 10px; padding: 12px; text-decoration: none; display: block; }
        .nav-link.active { background-color: #f3a661; color: #000; font-weight: bold; }
        .main-content { margin-left: 17%; padding: 30px; }
        .form-card { background-color: #1e1e1e; border-radius: 20px; padding: 30px; border: 1px solid #333; }
        .form-control { background-color: #121212; border: 1px solid #333; color: #fff; }
        .form-control:focus { background-color: #121212; color: #fff; border-color: #f3a661; box-shadow: none; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4 class="mb-5 text-warning fw-bold text-center">☕ BOPAT Admin</h4>
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
                <a class="nav-link" href="{{ route('admin.products') }}">🍴 Manajemen Menu</a>
                <a class="nav-link" href="{{ route('admin.customers') }}">👥 Pelanggan</a>
                <a class="nav-link" href="{{ route('admin.orders') }}">📦 Pesanan</a>
                <a class="nav-link" href="{{ route('admin.reports') }}">📈 Laporan</a>
                <a class="nav-link active" href="{{ route('admin.settings') }}">⚙️ Pengaturan</a>
            </nav>
        </div>
        <div class="col-md-10 main-content">
            <h2 class="fw-bold mb-4">⚙️ Pengaturan Toko</h2>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-card shadow">
                        <form>
                            <div class="mb-3">
                                <label class="form-label text-secondary">Nama Coffee Shop</label>
                                <input type="text" class="form-control" value="BOPAT Coffee & Eatery">
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-secondary">Alamat Toko</label>
                                <textarea class="form-control">Jl. Kopi No. 123, Tangerang</textarea>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold">Update Profil Toko</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>