@extends('user.layouts.app')

@section('title', 'Menu | CoffeeHub')

@section('content')
<div class="container py-5">

    <!-- JUDUL -->
    <div class="text-center mb-5">
        <h2 class="fw-bold">Pilihan Menu Teman Coffe</h2>
        <p>Pilih menu favoritmu, makanan atau minuman</p>
    </div>

    <!-- KATEGORI -->
    <div class="row justify-content-center g-4">

        <!-- MAKANAN -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-80 text-center">
                <img src="{{ asset('storage/foto makanan.jpg') }}">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Makanan</h5>
                    <p class="card-text">Aneka makanan lezat pendamping kopi</p>
                    <a href="{{ route('menu.makanan') }}" class="btn btn-dark">
                        Lihat Menu
                    </a>
                </div>
            </div>
        </div>

        <!-- PASTRY -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-80 text-center">
                <img src="{{ asset('storage/foto tiramisu cake.jpg') }}">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Pastry</h5>
                    <p class="card-text">Aneka makanan lezat pendamping kopi</p>
                    <a href="{{ route('menu.pastry') }}" class="btn btn-dark">
                        Lihat Menu
                    </a>
                </div>
            </div>
        </div>

        <!-- MINUMAN -->
        <div class="col-md-4">
            <div class="card shadow border-0 h-100 text-center">
                <img src="{{ asset('storage/foto minuman.jpg') }}">
                <div class="card-body">
                    <h5 class="card-title fw-bold">Minuman</h5>
                    <p class="card-text">Kopi dan minuman segar pilihan</p>
                    <a href="{{ route('menu.minuman') }}" class="btn btn-dark">
                        Lihat Menu
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection