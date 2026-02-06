<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan - CoffeeHub Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #fff; font-family: 'Poppins', sans-serif; }
        .sidebar { min-height: 100vh; background-color: #1e1e1e; padding: 20px; position: fixed; width: 16.6%; }
        .nav-link { color: #aaa; border-radius: 10px; margin-bottom: 10px; padding: 12px; text-decoration: none; display: block; }
        .nav-link.active { background-color: #f3a661; color: #000; font-weight: bold; }
        .main-content { margin-left: 17%; padding: 30px; }
        .table-container { background-color: #1e1e1e; border-radius: 20px; padding: 25px; border: 1px solid #333; }
        .table { color: #fff; border-color: #333; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4 class="mb-5 text-warning fw-bold text-center">☕ CoffeeHub</h4>
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">📊 Dashboard</a>
                <a class="nav-link" href="{{ route('admin.products') }}">🍴 Manajemen Menu</a>
                <a class="nav-link" href="{{ route('admin.customers') }}">👥 Pelanggan</a>
                <a class="nav-link active" href="{{ route('admin.orders') }}">📦 Pesanan</a>
                <a class="nav-link" href="{{ route('admin.reports') }}">📈 Laporan</a>
                <a class="nav-link" href="{{ route('admin.settings') }}">⚙️ Pengaturan</a>
            </nav>
        </div>
        <div class="col-md-10 main-content">
            <h2 class="fw-bold mb-4">📦 Pesanan Masuk</h2>
            <div class="table-container shadow">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID ORDER</th>
                            <th>PELANGGAN</th>
                            <th>PESANAN</th>
                            <th>TOTAL</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#BPT-001</td>
                            <td>Budi Santoso</td>
                            <td>1x Americano Hot, 1x Croissant</td>
                            <td class="text-warning">Rp 55.000</td>
                            <td><span class="badge bg-info text-dark">Diproses</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>