@extends('user.layouts.app')

@section('title', 'Detail Pastry | CoffeeHub')

@section('content')

<div class="text-center mb-5">
    <h3 class="fw-bold">Detail Pastry</h3>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
        <img src="{{ $menu->gambar ? asset('storage/' . $menu->gambar) : asset('images/default.jpg') }}" 
            class="img-fluid rounded" alt="{{ $menu->nama }}">
        </div>
        <div class="col-md-6">
            <h2 class="fw-bold">{{ $menu->nama }}</h2>
            <h3 class="text-danger">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h3>
            <p class="text-muted">{{ $menu->deskripsi }}</p>

            <div class="d-flex align-items-center mb-3">
                <button class="btn btn-outline-dark" id="decrease">-</button>
                <input type="number" id="quantity" value="1" min="1" 
                       class="form-control mx-2 text-center" style="width: 60px;" readonly>
                <button class="btn btn-outline-dark" id="increase">+</button>
            </div>

            <button class="btn btn-dark w-80 py-2" id="addToCart">
                + Keranjang Rp <span id="totalPrice">{{ number_format($menu->harga, 0, ',', '.') }}</span>
            </button>
        </div>
        <div class="col-md-3 mb-2">
        <a href="{{ route('order.konfirmasi') }}" class="btn btn-dark w-80 py-2">
            Beli Sekarang
        </a>
    </div>
</div>
    </div>
</div>

<script>
    const hargaAsli = {{ $menu->harga }}; // Pastikan ini mengambil angka murni (25000)
    let qty = 1;

    function updateHarga() {
        document.getElementById('quantity').value = qty;
        let total = hargaAsli * qty;
        
        // Menggunakan id-ID agar muncul titik sebagai pemisah ribuan
        document.getElementById('totalPrice').textContent = total.toLocaleString('id-ID');
    }

    document.getElementById('increase').addEventListener('click', () => {
        qty++;
        updateHarga();
    });

    document.getElementById('decrease').addEventListener('click', () => {
        if (qty > 1) {
            qty--;
            updateHarga();
        }
    });
</script>
@endsection