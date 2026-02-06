@extends('user.layouts.app')

@section('content')

<!-- HERO -->
<section class="hero d-flex align-items-center">
    <div class="container text-center text-white">
        <h1 class="fw-bold display-4">Welcome to CoffeeHub ☕</h1>
        <p class="mt-3">Tempat menikmati kopi berkualitas dan berbagi cerita.</p>

        <div class="mt-4">
            <a href="{{ route('menu') }}" class="btn btn-coffee me-2">Lihat Menu</a>
            <a href="#" class="btn btn-outline-light">Order Now</a>
        </div>
    </div>
</section>

<!-- SECITON ABOUT US -->
<section class="about-us">
    <div class="about-container">
        <div class="about-text">
            <span class="about-tag"> About Us</span>
            <h2>CoffeeHub — Teman Setia di Setiap Cerita</h2>
            <p>
                CoffeeHub hadir sebagai ruang hangat untuk menikmati kopi berkualitas,
                makanan lezat, dan momen kebersamaan. Kami percaya bahwa secangkir kopi
                bukan hanya tentang rasa, tapi juga tentang cerita yang tercipta
                di setiap tegukan.
            </p>
            <p>
                Dari biji kopi pilihan, proses penyajian yang penuh perhatian,
                hingga suasana nyaman — semua kami siapkan untuk menemani
                hari-harimu.
            </p>

            <a href="{{ route('menu') }}" class="about-btn">
                Lihat Menu
            </a>
        </div>

        <div class="about-image">
            <img src="{{ asset('storage/menu/barista.jpg') }}" class="card-img-top">
        </div>
    </div>
</section>

<!-- FAVORITE MENU -->
<section class="py-5" style="background:#f6f1d3;">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">Favorit Teman Coffe</h2>

        <div class="row g-4">

            <!-- ITEM -->
            <div class="col-md-3">
                <div class="menu-card text-center">
                <img src="{{ asset('storage/menu/cold brew.jpg') }}" alt="Cold Brew">
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3 px-2">
                    <h6 class="fw-bold mb-0">Cold Brew</h6>
                </div>
            </div>

            <div class="col-md-3">
                <div class="menu-card text-center">
                <img src="{{ asset('storage/menu/americano 2.jpg') }}" alt="Americano">
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3 px-2">
                    <h6 class="fw-bold mb-0">Americano</h6>
                </div>
            </div>

            <div class="col-md-3">
                <div class="menu-card text-center">
                <img src="{{ asset('storage/menu/Ice Capuccino.jpg') }}" alt="Cappucino">
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3 px-2">
                    <h6 class="fw-bold mb-0">Cappuccino</h6>
                </div>
            </div>

            <div class="col-md-3">
                <div class="menu-card text-center">
                <img src="{{ asset('storage/menu/Matcha.jpg') }}" alt="Matcha">
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3 px-2">
                    <h6 class="fw-bold mb-0">Matcha</h6>
                </div>
            </div>

        </div>
    </div>
</section>
    
<!-- TESTIMONI -->
<section class="testimoni">
    <h2>Apa Kata Mereka <span>💬</span></h2>

    <div class="testimoni-grid">
        <div class="testi-card">
            <p>“ Kopinya enak banget dan tempatnya nyaman!”</p>
            <h4>— Andini</h4>
        </div>

        <div class="testi-card">
            <p>“ Cocok buat nugas dan nongkrong.”</p>
            <h4>— Raka</h4>
        </div>

        <div class="testi-card">
            <p>“ Pelayanan ramah dan suasananya hangat.”</p>
            <h4>— Sinta</h4>
        </div>
    </div>
</section>

<!-- LOCATION -->
<section class="location">
    <h2>Location & Contact <span></span></h2>

    <div class="location-wrapper">
        <div class="location-info">
            <h3>CoffeeHub</h3>
            <p>Jl. Raya Mauk No.123, Tangerang</p>
            <p>Buka setiap hari: <b>08.00 – 22.00</b></p>

            <div class="contact">
                <p>📷 Instagram: <span>@coffeehub</span></p>
                <p>📧 Email: <span>coffeehub@email.com</span></p>
            </div>
        </div>

        <div class="location-map">
            <iframe 
                src="https://www.google.com/maps?q=tangerang&output=embed"
                allowfullscreen
                loading="lazy">
            </iframe>
        </div>
    </div>
</section>
@endsection