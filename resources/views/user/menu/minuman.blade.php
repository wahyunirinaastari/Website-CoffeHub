@extends('user.layouts.app')

@section('title', 'Menu Minuman | CoffeeHub')

@section('content')
<div class="container my-5">

    <!-- JUDUL -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Menu Minuman</h2>
        <p class="text-muted">Temukan minuman favoritmu dan segelas kopi yang nikmat</p>
    </div>

    <!-- GRID MENU -->
    <div class="row g-4">

        <!-- ITEM 1 -->
    <div class="row">
        @foreach ($menus as $menu)
    <div class="col-md-4 mb-3">
        <div class="card">
            <img src="{{ asset('storage/'.$menu->gambar) }}" class="card-img-top">
            <div class="card-body">
                <h5>{{ $menu->nama_menu }}</h5>
                <p>Rp {{ number_format($menu->harga) }}</p>
                <p>{{ $menu->deskripsi }}</p>
            </div>
        </div>
    </div>
        @endforeach
</div>


        <!-- ITEM 2 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Americano 2.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Americano</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 3 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Vanilla Latte.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Vanilla Latte </h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 4 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Kopi Gula Aren.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Kopi Gula Aren</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 5 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Salted Caramel Latte.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Salted Caramel Latte</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 6 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Cold Brew.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Iced Cold Brew</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 7 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Ice Capuccino.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Capuccino</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 8 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Caramel Hazelnut.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Caramel Hazelnut</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 9 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Es Jeruk.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Es Jeruk</h6>
                    <p class="price">Rp 18.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 10 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Matcha.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Matcha</h6>
                    <p class="price">Rp 22.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 11 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Jasmine Tea.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold">Jasmine Tea</h6>
                    <p class="price">Rp 20.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

        <!-- ITEM 12 -->
        <div class="col-md-3 col-sm-6">
            <div class="card menu-card shadow">
                <img src="{{ asset('storage/menu/Le Mineral.jpg') }}" class="card-img-top">
                <div class="card-body">
                    <h6 class="fw-bold"> Air Mineral </h6>
                    <p class="price">Rp 19.000</p>
                    <button class="btn btn-outline-light btn-sm">Detail</button>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
