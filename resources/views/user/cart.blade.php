@extends('user.layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Keranjang Belanja</h2>
    
    <div id="cartItems">
        <!-- Items akan dimuat via JavaScript -->
    </div>

    <div class="text-end mt-4">
        <h4>Total: Rp <span id="grandTotal">0</span></h4>
        <button class="btn btn-success">Checkout</button>
    </div>
</div>

<script>
    loadCart();

    function loadCart() {
        fetch('{{ route('cart.get') }}')
            .then(response => response.json())
            .then(data => {
                displayCart(data.items, data.total);
            });
    }

    function displayCart(items, total) {
        const container = document.getElementById('cartItems');
        container.innerHTML = '';

        items.forEach(item => {
            container.innerHTML += `
                <div class="card mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>${item.nama_menu}</h5>
                            <p>Rp ${item.harga.toLocaleString('id-ID')}</p>
                        </div>
                        <div class="d-flex align-items-center">
                            <button class="btn btn-sm btn-outline-secondary" 
                                    onclick="updateCart(${item.id}, 'decrease')">-</button>
                            <span class="mx-3">${item.quantity}</span>
                            <button class="btn btn-sm btn-outline-secondary" 
                                    onclick="updateCart(${item.id}, 'increase')">+</button>
                            <button class="btn btn-sm btn-danger ms-3" 
                                    onclick="removeFromCart(${item.id})">Hapus</button>
                        </div>
                        <div>
                            <strong>Rp ${item.subtotal.toLocaleString('id-ID')}</strong>
                        </div>
                    </div>
                </div>
            `;
        });

        document.getElementById('grandTotal').textContent = total.toLocaleString('id-ID');
    }

    function updateCart(cartId, action) {
        fetch('{{ route('cart.update') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ cart_id: cartId, action: action })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadCart();
            }
        });
    }

    function removeFromCart(cartId) {
        if (confirm('Hapus item ini?')) {
            fetch(`/cart/remove/${cartId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    loadCart();
                }
            });
        }
    }
</script>
@endsection