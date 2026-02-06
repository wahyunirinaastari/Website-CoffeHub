<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin | CoffeeHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1f1c2c, #928dab);
        }

        .login-card {
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,.2);
        }

        .login-left {
            background: linear-gradient(135deg, #3f2b96, #a8c0ff);
            color: #fff;
            padding: 40px;
        }

        .login-left h2 {
            font-weight: 700;
        }

        .login-right {
            padding: 40px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
        }

        .btn-login {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .login-left {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container min-vh-100 d-flex align-items-center justify-content-center">
    <div class="row login-card bg-white w-100" style="max-width: 900px;">

        {{-- LEFT --}}
        <div class="col-md-6 login-left d-flex flex-column justify-content-center">
            <h2>Selamat Datang Admin</h2>
            <p class="mt-3">
                Kelola menu, pesanan, dan laporan CoffeeHub dengan mudah dan cepat.
            </p>
            <small class="opacity-75 mt-4">
                © {{ date('Y') }} CoffeeHub
            </small>
        </div>

        {{-- RIGHT --}}
        <div class="col-md-6 login-right">
            <h4 class="fw-bold mb-4 text-center">Login Admin</h4>

            <form method="POST" action="{{ route('admin.login.process') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="admin@email.com" required autofocus>

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="••••••••" required>

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Button --}}
                <div class="row g-2 mt-4">
                <div class="col-md-6">
                    <button type="submit" class="btn btn-dark w-100 py-2 shadow-sm rounded-pill">
                        Masuk
                    </button>
                </div>
    
                <div class="col-md-6">
                    <a href="{{ route('admin.register') }}" class="btn btn-outline-dark w-100 py-2 shadow-sm rounded-pill">
                        Daftar
                    </a>
                </div>
            </div>
                
            </form>
        </div>

    </div>
</div>

</body>
</html>