@extends('user.layouts.app')

@section('title', 'Detail Minuman')

@section('content')
<div class="container py-5">
    <div class="row">
        {{-- Gambar Produk --}}
        <div class="col-md-5">
            <div class="card">
            <img src="{{ asset('storage/'.$menu->image) }}" class="card-img-top">
            <h3 class="fw-bold">{{ $menu->name }}</h3>
            <h4 class="text-danger mb-3">
                Rp {{ number_format($menu->price) }}
            </h4>

        <p class="text-muted">
            {{ $menu->description }}
        </p>

            </div>
        </div>

        {{-- Detail Produk --}}
        <div class="col-md-7">
            <h3 class="fw-bold">Ice Coffee Latte</h3>
            <h4 class="text-danger mb-3">Rp 18.000</h4>

            <p class="text-muted">
                Minuman kopi dengan susu segar yang disajikan dingin maupun panas.
            </p>

            {{-- Suhu --}}
            <div class="mb-4">
                <label class="fw-semibold mb-2 d-block">Suhu / Temperature</label>
                <button class="btn btn-outline-dark me-2">Ice</button>
                <button class="btn btn-outline-dark">Hot</button>
            </div>

            {{-- Size --}}
            <div class="mb-4">
                <label class="fw-semibold mb-2 d-block">Size</label>
                <button class="btn btn-outline-dark me-2">Regular</button>
                <button class="btn btn-outline-dark me-2">Large</button>
                <button class="btn btn-outline-dark">Jumbo</button>
            </div>

            {{-- Quantity --}}
            <div class="d-flex align-items-center mb-4">
                <button class="btn btn-outline-dark">-</button>
                <span class="mx-3 fs-5">1</span>
                <button class="btn btn-outline-dark">+</button>
            </div>

            {{-- Button Keranjang --}}
            <a href="{{ route('order.konfirmasi') }}" class="btn btn-dark w-100 mt-3">
                + Keranjang Rp 18.000
            </a>
        </div>
    </div>
</div>
@endsection