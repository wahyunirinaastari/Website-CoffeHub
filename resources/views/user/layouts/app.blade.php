<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'CoffeeHub')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Playfair Display', Poppins;
        }
        .navbar {
            background-color: #EAD094
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
        }
        .hero {
            background: linear-gradient(rgba(0,0,0,.6), rgba(0,0,0,.6)),
                        url('https://images.unsplash.com/photo-1509042239860-f550ce710b93') center/cover;
            height: 90vh;
            color: white;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }
        .btn-coffee {
            background-color: #c49b63;
            color: #fff;
            border-radius: 30px;
            padding: 10px 25px;
        }
        footer {
            background-color: #EAD094;
            color: #fff;
        }

        .testimoni {
            padding: 80px 8%;
            background: #fffdf5;
            text-align: center;
        }

        .testimoni h2 {
            font-size: 32px;
            margin-bottom: 50px;
            color: #2d1e12;
        }

        .testimoni-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 30px;
        }

        .testi-card {
            background: #ffffff;
            padding: 30px 25px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            position: relative;
            transition: all 0.3s ease;
        }

        .testi-card::before {
            content: "❝";
            font-size: 50px;
            color: #e6d08c;
            position: absolute;
            top: 15px;
            left: 20px;
        }

        .testi-card p {
            font-size: 16px;
            color: #4a3b2a;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .testi-card h4 {
            font-weight: 600;
            color: #6b4a2b;
        }

        .testi-card:hover {
            transform: translateY(-8px);
        }

        .location {
            padding: 80px 8%;
            background: #f7f3d0;
        }

        .location h2 {
            text-align: center;
            font-size: 32px;
            margin-bottom: 50px;
            color: #2d1e12;
        }

        .location-wrapper {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 40px;
            align-items: center;
        }

        .location-info h3 {
            font-size: 26px;
            margin-bottom: 15px;
            color: #3a2c1a;
        }

        .location-info p {
            font-size: 16px;
            color: #4a3b2a;
            margin-bottom: 10px;
        }

        .contact p span {
            font-weight: 600;
        }

        .location-map iframe {
            width: 100%;
            height: 300px;
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

    /* Responsive */
        @media (max-width: 900px) {
        .location-wrapper {
            grid-template-columns: 1fr;
    }
        }

        .about-us {
            background: #f7f3d0;
            padding: 80px 8%;
        }

        .about-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-tag {
            display: inline-block;
            background: #e6d08c;
            color: #3a2c1a;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .about-text h2 {
            font-size: 36px;
            color: #2d1e12;
            margin-bottom: 20px;
        }

        .about-text p {
            color: #4a3b2a;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 16px;
        }

        .about-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 28px;
            background: #6b4a2b;
            color: #fff;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .about-btn:hover {
            background: #4a321e;
            transform: translateY(-2px);
        }

        .about-image img {
            width: 100%;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        /* Responsive */
            @media (max-width: 900px) {
        .about-container {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .about-image img {
        max-width: 420px;
        margin: 0 auto;
        }
        }

        .menu-card {
            border-radius: 20px;
            overflow: hidden;
            background: #EAD094;
            color: white;
            transition: transform 0.3s ease;
        }

        .menu-card:hover {
            transform: translateY(-5px);
        }

        .menu-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .menu-card .card-body {
            text-align: center;
        }

        .menu-card .price {
            color: #000000
            font-weight: bold;
        }


        /* GAMBAR DI DALAM KOTAK */
        .menu-img-box img {
            width: 85%;
            height: auto;
            object-fit: contain;
        }

        .detail-img-box {
            background: #0b4d3a;
            border-radius: 20px;
            padding: 20px;
            height: 320px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .detail-img-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

    /* QTY */
        .qty-box {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .qty-box button {
            width: 36px;
            height: 36px;
            border: none;
            border-radius: 8px;
            font-size: 20px;
            background: #ddd;
        }

        .qty-box span {
            font-size: 18px;
            font-weight: bold;
        }

        .payment-card img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            margin-bottom: 6px;
        }

    /* BUTTON */
        .btn-add-cart {
            background: #c49b63;
            color: #fff;
            border-radius: 30px;
            padding: 10px 25px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">CoffeeHub</a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <a class="nav-link" href="{{ route('menu') }}">Menu</a>
                <li class="nav-item"><a class="nav-link" href="#">Location</a></li>
            </ul>
        </div>
    </div>
</nav>

@yield('content')

<!-- FOOTER -->
<footer class="text-center py-4">
    <p class="mb-0">© 2026 by CoffeeHub. All Rights Reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>