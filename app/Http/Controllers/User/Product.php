<?php

namespace App\Http\Controllers\User; // Baris ini sudah ada

use App\Http\Controllers\Controller; // Baris ini sudah ada
use Illuminate\Http\Request;         // Baris ini sudah ada

// TAMBAHKAN BARIS DI BAWAH INI
use App\Models\Product; 

class MenuController extends Controller
{
    public function makanan()
    {
        // Baris 19 yang menyebabkan error
        $menus = Product::where('kategori', 'Makanan')->get();

        // Baris 24 untuk mengirim ke view
        return view('user.menu_makanan', compact('menus'));
    }
}