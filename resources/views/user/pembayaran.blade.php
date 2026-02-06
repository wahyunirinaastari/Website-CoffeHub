@extends('user.layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Pembayaran Langsung</h4>
        <a href="#" class="text-primary fw-semibold">Lihat Semua</a>
    </div>

    {{-- METODE PEMBAYARAN (GESER) --}}
    <div class="d-flex gap-3 overflow-auto pb-3">

        {{-- QRIS --}}
        <div class="payment-card">
            <img src="{{ asset('storage/menu/qris.jpg') }}" class="card-img-top">
            <p>QRIS</p>
        </div>

        {{-- GOPAY --}}
        <div class="payment-card">
            <img src="{{ asset('storage/menu/gopay.jpg') }}" class="card-img-top">
            <p>GoPay</p>
        </div>

        {{-- DANA --}}
        <div class="payment-card">
            <img src="{{ asset('storage/menu/dana.png') }}" class="card-img-top">
            <p>DANA</p>
        </div>

        {{-- OVO --}}
        <div class="payment-card">
            <img src="{{ asset('storage/menu/ovo.jpg') }}" class="card-img-top">
            <p>OVO</p>
        </div>

        {{-- ShopeePay --}}
        <div class="payment-card">
            <img src="{{ asset('storage/menu/ShopeePay.jpg') }}" class="card-img-top">
            <p>ShopeePay</p>
        </div>

    </div>

    <hr>

    {{-- RINGKASAN PESANAN --}}
    <h5>Pesanan</h5>
    <p>1x Ice Coffee Latte<br>Regular | Ice</p>

    <div class="d-flex justify-content-between">
        <span>Subtotal</span>
        <strong>Rp 18.000</strong>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <span>Total Pembayaran</span>
        <strong>Rp 18.000</strong>
    </div>

    <button class="btn btn-light w-100">
        Bayar Rp 18.000
    </button>

</div>
@endsection
