<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Baru - BOPAT Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 15px;
            margin-top: 50px;
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .form-label {
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h2 class="text-primary fw-bold text-center mb-4">Tambah Menu Baru</h2>

                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="nama_menu" class="form-label fw-bold">Nama Menu</label>
                            <input type="text" name="nama_menu" id="nama_menu" class="form-control" placeholder="Contoh: Es Kopi Creamy" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label fw-bold">Kategori</label>
                            <select name="kategori" id="kategori" class="form-select" required>
                                <option value="" selected disabled>Pilih Kategori</option>
                                <option value="Minuman">Minuman 🥤</option>
                                <option value="Makanan">Makanan 🍔</option>
                                <option value="Makanan">Pastry 🍔</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label fw-bold">Harga (Rp)</label>
                            <input type="number" name="harga" id="harga" class="form-control" placeholder="Masukkan Harga" required>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label fw-bold">Deskripsi</label>
                            <textarea name="deskripsi" id="deskripsi" rows="3" class="form-control" placeholder="Penjelasan singkat menu..."></textarea>
                        </div>

                        <div class="mb-4">
                            <label for="gambar" class="form-label fw-bold">Foto Produk</label>
                            <input type="file" name="gambar" id="gambar" class="form-control" required>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary fw-bold py-2">Simpan Menu</button>
                            <a href="{{ route('admin.products') }}" class="btn btn-outline-secondary py-2">Batal</a>
                        </div>
                    </form>
                    </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>