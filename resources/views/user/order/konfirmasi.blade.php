@extends('user.layouts.app')

@section('content')
<div class="container my-5">

    <h4 class="mb-4 text-center">Konfirmasi Pesanan</h4>

    {{-- Pilih metode --}}
    <div class="d-flex justify-content-center gap-3 mb-4">
        <button class="btn btn-outline-dark active">Dine In</button>
        <button class="btn btn-outline-dark">Delivery</button>
    </div>

    {{-- Lokasi --}}
    <div class="mb-3">
        <strong>Lokasi Coffeeshop</strong>
        <p class="mb-0">CoffeeHub - Tangerang</p>
    </div>

    <hr>

    {{-- Pesanan (Sekarang Dinamis) --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            {{-- Mengambil Nama Menu dari Database --}}
            <h6 class="mb-1">{{ $menu->nama_menu }}</h6>
            <small>Kategori: {{ $menu->kategori }}</small><br>
            {{-- Format Rupiah Otomatis --}}
            <strong>Rp {{ number_format($menu->harga, 0, ',', '.') }}</strong>
        </div>

        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-secondary btn-sm">-</button>
            <span>1</span>
            <button class="btn btn-outline-secondary btn-sm">+</button>
        </div>
    </div>

    <button class="btn btn-outline-dark btn-sm mb-3">
        + Tambah Pesanan
    </button>

    <hr>

    {{-- Total --}}
    <div class="d-flex justify-content-between mb-4">
        <strong>Total</strong>
        <strong class="text-warning">Rp {{ number_format($menu->harga, 0, ',', '.') }}</strong>
    </div>

    {{-- CTA --}}
    <a href="{{ route('pembayaran') }}" class="btn btn-warning w-100 fw-bold">
        Pilih Pembayaran
    </a>
</div>
@endsection