@extends('user.layouts.app')

@section('title', 'Menu Pastry | CoffeeHub')

@section('content')
<div class="container my-5">

    <!-- JUDUL -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Menu Pastry</h2>
        <p class="text-muted">Temukan Cemilan Favotitmu Disini</p>
    </div>

    <!-- GRID MENU -->
    <div class="row g-4">

        <!-- ITEM 1 -->
        <div class="col-md-3 col-sm-6">
        <div class="card menu-card shadow-sm border-0" style="border-radius: 20px; background-color: #EBD392;">
                <img src="{{ asset('storage/menu/Cookiess.jpg') }}" class="card-img-top" style="height: 200px; object-fit: cover; border-radius: 20px 20px 0 0;">
                <div class="card-body text-center">
                    <h5 class="card-title fw-bold text-white">Cookies</h5>
                    <p class="card-text text-white">Rp 25.000</p>
                    <a href="{{ route('menu.pastry.detail', 1) }}" class="btn btn-outline-light btn-sm w-100">
                        Detail
                    </a>
            </div>
            </div>
        </div>

        <!-- ITEM 2 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Dimsum.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Dimsum </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 3 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Kentang Goreng.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Kentang Goreng </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 4 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Lumpia Ayam.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Lumpia Ayam </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 5 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Nugget Ayam.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Nugget </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 6 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Pisang Bakar.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Pisang Bakar </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 7 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Roti Bakar.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Roti Bakar </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 8 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Cireng Isi.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Cireng Isi</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 9 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Rujak Cireng.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Rujak Cireng </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 10 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Chicken Wings.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Chicken Wings </h6>
                    <p class="price">Rp 22.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 11 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Roti Bakar.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Roti Bakar</h6>
                    <p class="price">Rp 20.000</p>
                    <a href="{{ route('menu.pastry.detail', 'roti bakar') }}"
                        class="btn btn-outline-light btn-sm">
                        Detail
                    </a>
                </div>
            </div>
        </div>

        <!-- ITEM 12 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Sosis Bakar.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Sosis Bakar </h6>
                    <p class="price">Rp 19.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection