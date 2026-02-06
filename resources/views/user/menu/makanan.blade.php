@extends('user.layouts.app')

@section('title', 'Menu Makanan | CoffeeHub')

@section('content')
<div class="container my-5">

    <!-- JUDUL -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Menu Makanan</h2>
        <p class="text-muted">Temukan Makanan favoritmu</p>
    </div>

    <!-- GRID MENU -->
    <div class="row g-4">

    <div class="row">
    @foreach($menus as $m)
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm">
            <img src="{{ asset('storage/' . $m->gambar) }}" class="card-img-top" alt="{{ $m->nama_menu }}">
            <div class="card-body text-center">
                <h5 class="fw-bold">{{ $m->nama_menu }}</h5>
                <p class="text-warning fw-bold">Rp {{ number_format($m->harga, 0, ',', '.') }}</p>
                <a href="{{ route('menu.detail-makanan', $m->id) }}" class="btn btn-outline-dark btn-sm w-100">
                    Detail
                </a>
            </div>
        </div>
    </div>
    @endforeach
    </div>

        <!-- ITEM 2 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Rice Bowl.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Rice Bowl</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 3 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Nasi Goreng.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Nasi Goreng </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 4 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Mi Goreng.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Mi Goreng</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 5 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Nasi Ayam.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Nasi Ayam</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 6 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Baso Aci.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Baso Aci</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 7 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Mie Nyemek.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Mie Nyemek </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 8 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Chicken Beef Teriyaki.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Chicken Beef Teriyaki</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 9 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Ayam Goreng.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Ayam Goreng</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 10 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Ayam.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Ayam Pedas </h6>
                    <p class="price">Rp 22.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 11 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Pasta.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Pasta </h6>
                    <p class="price">Rp 20.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 12 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Nasi Putih.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Nasi Putih </h6>
                    <p class="price">Rp 19.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection