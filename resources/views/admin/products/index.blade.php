<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Menu - CoffeHub Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #fff; font-family: 'Poppins', sans-serif; }
        .sidebar { min-height: 100vh; background-color: #1e1e1e; padding: 20px; }
        .nav-link { color: #aaa; border-radius: 10px; margin-bottom: 10px; }
        .nav-link.active { background-color: #f3a661; color: #000; font-weight: bold; }
        
        .main-content { background-color: #121212; padding: 30px; }
        .table-container { background-color: #1e1e1e; border-radius: 20px; padding: 20px; border: 1px solid #333; }
        
        .table { color: #fff; border-color: #333; }
        .table thead th { border-bottom: 2px solid #333; color: #aaa; text-transform: uppercase; font-size: 12px; }
        .table tbody td { vertical-align: middle; border-bottom: 1px solid #333; padding: 15px; }
        
        .badge-kategori { background-color: #00bcd4; color: #000; font-weight: bold; padding: 5px 15px; border-radius: 8px; font-size: 12px; }
        .harga-text { color: #4caf50; font-weight: bold; }
        .btn-tambah { background-color: #f3a661; color: #000; border-radius: 20px; font-weight: bold; border: none; padding: 8px 25px; }
        .action-btn { background: #333; color: #fff; border: 1px solid #444; border-radius: 8px; padding: 5px 10px; }
        .btn-delete { color: #ff5252; border-color: #ff5252; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar text-center">
            <h4 class="mb-5 text-warning fw-bold"> CoffeHub <span class="text-white">Admin</span></h4>
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="nav-link active" href="#">🍴 <a href="{{ route('admin.products.create') }}" class="btn btn-warning fw-bold">Manajemen Menu</a>
                <a class="nav-link mt-5 text-danger" href="#">Logout</a>
            </nav>
        </div>

        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold">☕ Daftar Menu Kopi</h2>
                    <p class="text-secondary small">Kelola ketersediaan makanan dan minuman.</p>
                </div>
                <a href="{{ route('admin.products.create') }}" class="btn btn-warning fw-bold">
            </div>

            <div class="table-container shadow">
                <div class="d-flex justify-content-between mb-4">
                    <div class="btn-group">
                        <button class="btn btn-outline-warning active px-4">Semua</button>
                        <button class="btn btn-outline-warning px-4">Minuman</button>
                        <button class="btn btn-outline-warning px-4">Makanan</button>
                    </div>
                    <input type="text" class="form-control bg-dark text-white border-secondary w-25" placeholder="Cari nama menu...">
                </div>

                <table class="table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>GAMBAR</th>
                            <th>NAMA MENU</th>
                            <th>KATEGORI</th>
                            <th>HARGA</th>
                            <th>DESKRIPSI</th>
                            <th class="text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><img src="{{ asset('storage/'.$item->gambar) }}" width="50" class="rounded shadow"></td>
                            <td class="fw-bold">{{ $item->nama_menu }}</td>
                            <td><span class="badge-kategori">{{ $item->kategori }}</span></td>
                            <td><span class="harga-text">Rp {{ number_format($item->harga, 0, ',', '.') }}</span></td>
                            <td class="small text-secondary">{{ Str::limit($item->deskripsi, 50) }}</td>
                            <td class="text-center">
                                <button class="action-btn me-2">✏️</button>
                                <button class="action-btn btn-delete">🗑️</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-5">Belum ada menu tersedia.</td>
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