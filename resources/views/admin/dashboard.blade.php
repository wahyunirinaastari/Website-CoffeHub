<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin | CoffeeHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background-color: #f6efe8;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #2d2d2d;
            color: #fff;
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #444;
        }
        .stat-card {
            border-radius: 15px;
        }
        .profile-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
        }
    </style>
</head>

<body>
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar p-4">
    <div class="d-flex align-items-center mb-5">
        <span class="fs-4 fw-bold">☕ CoffeeHub</span>
    </div>
    
    <ul class="nav flex-column gap-3">
        <li class="nav-item">
            <a class="nav-link p-2 {{ Route::is('admin.dashboard') ? 'text-warning fw-bold' : 'text-white-50' }}" 
               href="{{ route('admin.dashboard') }}">Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link p-2 {{ Route::is('admin.products.*') ? 'text-warning fw-bold' : 'text-white-50' }}" 
                href="{{ route('admin.products') }}">Products</a>
        </li>
        <li class="nav-item">
            <a class="nav-link p-2 {{ Route::is('admin.customers') ? 'text-warning fw-bold' : 'text-white-50' }}" 
                href="{{ route('admin.customers') }}">Customers</a>
        </li>
        <li class="nav-item">
            <a class="nav-link p-2 {{ Route::is('admin.orders') ? 'text-warning fw-bold' : 'text-white-50' }}" 
                href="{{ route('admin.orders') }}">Orders</a>
        </li>
        <li class="nav-item">
            <a class="nav-link p-2 {{ Route::is('admin.reports') ? 'text-warning fw-bold' : 'text-white-50' }}" 
                href="{{ route('admin.reports') }}">Reports</a>
        </li>
        <li class="nav-item">
            <a class="nav-link p-2 {{ Route::is('admin.settings') ? 'text-warning fw-bold' : 'text-white-50' }}" 
                href="{{ route('admin.settings') }}">Settings</a>
        </li>
    </ul>

    <div class="mt-5 pt-5">
        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm w-100 border-0 text-start ps-2">
                Logout
            </button>
        </form>
    </div>
</div>

        

        <!-- CONTENT -->
        <div class="col-md-10 p-4">

            <!-- TOPBAR -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <input type="text" class="form-control w-50" placeholder="Search...">
                <div class="d-flex align-items-center gap-3">
                    <span>🔔</span>
                    <img src="https://i.pravatar.cc/40" class="profile-img">
                    <strong>Admin</strong>
                </div>
            </div>

            <h4 class="mb-4">Hi, {{ Auth::guard('admin')->user()->name }} 👋</h4>

            <!-- STAT CARD -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="card stat-card p-3 shadow">
                        <small>Total Revenue</small>
                        <h4>Rp 150.000.000</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card p-3 shadow">
                        <small>Total Stores</small>
                        <h4>50</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card p-3 shadow">
                        <small>Total Orders</small>
                        <h4>1500</h4>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card p-3 shadow">
                        <small>New Customers</small>
                        <h4>1.000</h4>
                    </div>
                </div>
            </div>

            <!-- CHART + BEST SELLER -->
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="card p-4 shadow">
                        <h6>Transaction Activity</h6>
                        <canvas id="chart"></canvas>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card p-4 shadow">
                        <h6>Best Seller</h6>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item"> Butterschot Latte☕ - 200 pcs</li>
                            <li class="list-group-item">Americano ☕ - 100 pcs</li>
                            <li class="list-group-item"> Iced Cold Brew - 100 pcs</li>
                            <li class="list-group-item"> Cookies - 150 pcs</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('chart');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Apr', 'May', 'Jun', 'Jul', 'Aug'],
        datasets: [
            {
                label: 'Apps',
                data: [12, 9, 7, 8, 5],
                borderColor: 'red',
                tension: 0.4
            },
            {
                label: 'Offline',
                data: [3, 2, 4, 6, 3],
                borderColor: 'orange',
                tension: 0.4
            }
        ]
    }
});
</script>

</body>
</html>