<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin - CoffeeHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
        }
        .register-container {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            display: flex;
            width: 900px;
            max-width: 95%;
        }
        .register-info {
            background: linear-gradient(to bottom right, #6a11cb 0%, #2575fc 100%);
            color: white;
            padding: 40px;
            width: 45%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .register-form {
            padding: 40px;
            width: 55%;
        }
        .form-control {
            background-color: #f1f4f8;
            border: none;
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 5px;
        }
        .btn-dark {
            background-color: #1a1a2e;
            border: none;
            padding: 12px;
            border-radius: 10px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-dark:hover {
            background-color: #3e3e5e;
        }
        .text-link {
            color: #2575fc;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="register-info d-none d-md-flex">
        <h2 class="fw-bold mb-4">Selamat Bergabung Sebagai Admin</h2>
        <p class="opacity-75">Kelola menu, pesanan, dan laporan CoffeeHub dengan akses penuh sebagai admin.</p>
        <div class="mt-auto">
            <small>© 2026 CoffeeHub</small>
        </div>
    </div>

    <div class="register-form">
        <h3 class="fw-bold mb-4 text-center">Register Admin</h3>
        
        <form method="POST" action="{{ route('admin.register.process') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" placeholder="Masukkan nama" required>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold">Email</label>
                <input type="email" name="email" class="form-control" placeholder="admin@example.com" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="********" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label small fw-bold">Konfirmasi</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="********" required>
                </div>
            </div>

            <button type="submit" class="btn btn-dark w-100 mt-3">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center mt-4 small">
            Sudah punya akun? 
            <a href="{{ route('admin.login.process') }}" class="text-link">Login</a>
        </p>
    </div>
</div>

</body>
</html>