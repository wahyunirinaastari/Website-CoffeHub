<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    private function getSessionId()
    {
        if (!session()->has('cart_session_id')) {
            session()->put('cart_session_id', uniqid('cart_', true));
        }
        return session()->get('cart_session_id');
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'menu_id' => 'required|exists:menus,id',
            'quantity' => 'required|integer|min:1'
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $userId = Auth::id();
        $sessionId = $this->getSessionId();

        // Cek apakah item sudah ada di cart
        $cartItem = Cart::where('menu_id', $menu->id)
            ->where(function($query) use ($userId, $sessionId) {
                if ($userId) {
                    $query->where('user_id', $userId);
                } else {
                    $query->where('session_id', $sessionId);
                }
            })
            ->first();

        if ($cartItem) {
            // Update quantity jika sudah ada
            $cartItem->quantity += $request->quantity;
            $cartItem->subtotal = $cartItem->quantity * $cartItem->harga;
            $cartItem->save();
        } else {
            // Buat item baru
            Cart::create([
                'user_id' => $userId,
                'session_id' => $sessionId,
                'menu_id' => $menu->id,
                'nama_menu' => $menu->nama,
                'harga' => $menu->harga,
                'quantity' => $request->quantity,
                'subtotal' => $menu->harga * $request->quantity,
                'gambar' => $menu->gambar
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Berhasil ditambahkan ke keranjang',
            'cart_count' => $this->getCartCount()
        ]);
    }

    public function updateQuantity(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'action' => 'required|in:increase,decrease'
        ]);

        $cartItem = Cart::findOrFail($request->cart_id);

        if ($request->action === 'increase') {
            $cartItem->quantity += 1;
        } else {
            if ($cartItem->quantity > 1) {
                $cartItem->quantity -= 1;
            } else {
                $cartItem->delete();
                return response()->json([
                    'success' => true,
                    'message' => 'Item dihapus dari keranjang',
                    'deleted' => true
                ]);
            }
        }

        $cartItem->subtotal = $cartItem->quantity * $cartItem->harga;
        $cartItem->save();

        return response()->json([
            'success' => true,
            'quantity' => $cartItem->quantity,
            'subtotal' => $cartItem->subtotal,
            'total' => $this->getCartTotal()
        ]);
    }

    public function removeFromCart($id)
    {
        $cartItem = Cart::findOrFail($id);
        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item dihapus dari keranjang',
            'cart_count' => $this->getCartCount()
        ]);
    }

    public function getCart()
    {
        $userId = Auth::id();
        $sessionId = $this->getSessionId();

        $cartItems = Cart::where(function($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->get();

        return response()->json([
            'success' => true,
            'items' => $cartItems,
            'total' => $this->getCartTotal()
        ]);
    }

    private function getCartCount()
    {
        $userId = Auth::id();
        $sessionId = $this->getSessionId();

        return Cart::where(function($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->sum('quantity');
    }

    private function getCartTotal()
    {
        $userId = Auth::id();
        $sessionId = $this->getSessionId();

        return Cart::where(function($query) use ($userId, $sessionId) {
            if ($userId) {
                $query->where('user_id', $userId);
            } else {
                $query->where('session_id', $sessionId);
            }
        })->sum('subtotal');
    }
}