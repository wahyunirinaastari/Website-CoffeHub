@extends('user.layouts.app')

@section('title', 'Detail Makanan')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="{{ $menu->gambar ? asset('storage/' . $menu->gambar) : asset('images/default.jpg') }}" 
                 class="img-fluid" alt="{{ $menu->nama }}">
        </div>
        <div class="col-md-6">
            <h2>{{ $menu->nama }}</h2>
            <h3 class="text-danger">Rp {{ number_format($menu->harga, 0, ',', '.') }}</h3>
            <p>{{ $menu->deskripsi }}</p>

            <div class="d-flex align-items-center mb-3">
                <button class="btn btn-outline-secondary" id="decrease">-</button>
                <input type="number" id="quantity" value="1" min="1" 
                       class="form-control mx-2 text-center" style="width: 80px;" readonly>
                <button class="btn btn-outline-secondary" id="increase">+</button>
            </div>

            <button class="btn btn-dark w-80" id="addToCart">
                + Keranjang Rp <span id="totalPrice">{{ number_format($menu->harga, 0, ',', '.') }}</span>
            </button>

            <a href="{{ route('order.konfirmasi', $product->id) }}" class="btn btn-warning w-100 fw-bold">
    Bayar Sekarang
</a>
        </div>
    </div>
</div>

<script>
    const menuId = {{ $menu->id }};
    const harga = {{ $menu->harga }};
    let quantity = 1;

    // Tombol + (increase)
    document.getElementById('increase').addEventListener('click', function() {
        quantity++;
        updateDisplay();
    });

    // Tombol - (decrease)
    document.getElementById('decrease').addEventListener('click', function() {
        if (quantity > 1) {
            quantity--;
            updateDisplay();
        }
    });

    function updateDisplay() {
        document.getElementById('quantity').value = quantity;
        document.getElementById('totalPrice').textContent = 
            (harga * quantity).toLocaleString('id-ID');
    }

    // Add to Cart
    document.getElementById('addToCart').addEventListener('click', function() {
        fetch('{{ route('cart.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                menu_id: menuId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                // Reset quantity
                quantity = 1;
                updateDisplay();
                // Update cart count di navbar jika ada
                updateCartCount(data.cart_count);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Gagal menambahkan ke keranjang');
        });
    });

    function updateCartCount(count) {
        const cartBadge = document.getElementById('cartCount');
        if (cartBadge) {
            cartBadge.textContent = count;
        }
    }
</script>
@endsection