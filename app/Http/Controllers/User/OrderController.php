<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Product; // Pastikan model Product di-import
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index($id)
    {
        // Cari data produk berdasarkan ID
        $menu = Product::findOrFail($id);

        // Kirim data ke view konfirmasi
        return view('user.order.konfirmasi', compact('menu'));
    }
}
