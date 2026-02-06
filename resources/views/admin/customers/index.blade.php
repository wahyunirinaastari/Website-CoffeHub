<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Customers - CoffeeHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #121212; color: #fff; font-family: 'Poppins', sans-serif; }
        .sidebar { min-height: 100vh; background-color: #1e1e1e; padding: 20px; position: fixed; width: inherit; }
        .nav-link { color: #aaa; border-radius: 10px; margin-bottom: 10px; padding: 12px; }
        .nav-link:hover { background-color: #2d2d2d; color: #fff; }
        .nav-link.active { background-color: #f3a661; color: #000; font-weight: bold; }
        .main-content { margin-left: 16.66667%; padding: 30px; }
        .table-container { background-color: #1e1e1e; border-radius: 20px; padding: 25px; border: 1px solid #333; }
        .table { color: #fff; border-color: #333; }
        .badge-cust { background-color: #2d2d2d; color: #f3a661; border: 1px solid #f3a661; padding: 5px 12px; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4 class="mb-5 text-warning fw-bold text-center">☕ CoffeHub Admin</h4>
            <nav class="nav flex-column">
                <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('admin.products') }}">Products</a>
                <a class="nav-link active" href="{{ route('admin.customers') }}">👥 Pelanggan</a>
                <a class="nav-link"  href="{{ route('admin.orders') }}">Orders</a>
                <a class="nav-link" href="{{ route('admin.reports') }}">Reports</a>
                <a class="nav-link" href="{{ route('admin.settings') }}">Settings</a>
                <form action="{{ route('admin.logout') }}" method="POST" class="mt-5">
                    @csrf
                    <button type="submit" class="nav-link text-danger border-0 bg-transparent w-100 text-start">Logout</button>
                </form>
            </nav>
        </div>
        <div class="col-md-10 main-content">
            <h2 class="fw-bold mb-4">👥 Daftar Pelanggan</h2>
            <div class="table-container shadow">
                <table class="table">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>NAMA PELANGGAN</th>
                            <th>EMAIL</th>
                            <th>STATUS</th>
                            <th>TOTAL BELANJA</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td> Ririn</td>
                            <td>wahyuni@example.com</td>
                            <td><span class="badge-cust">Loyal Customer</span></td>
                            <td class="text-success fw-bold">Rp 500.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>