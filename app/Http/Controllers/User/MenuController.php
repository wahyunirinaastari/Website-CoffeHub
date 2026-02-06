<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        return view('user.menu.index', compact('menus'));
    }
    
    public function makanan()
    {
    // Mengambil data dari database yang kategorinya hanya 'Makanan'
    $menus = Product::where('kategori', 'Makanan')->get();

    // Mengirim data ke view menu makanan user
    return view('user.menu.makanan', compact('menus'));
    }

    public function minuman()
    {
        $menus = Menu::where('jenis', 'minuman')->get();
        return view('user.menu.minuman', compact('menus'));
    }

    public function pastry()
    {
        $menus = Menu::where('jenis', 'pastry')->get();
        return view('user.menu.pastry', compact('menus'));
    }

    // Detail Makanan
    public function detailMakanan($id)
    {
        $menu = Product::findOrFail($id);
        return view('user.menu.detail-makanan', compact('menu'));
    }

    // Detail Minuman (tambahan)
    public function detailMinuman($id)
    {
        $menu = Menu::findOrFail($id);
        return view('user.detail_makanan', compact('menu'));
    }

    public function konfirmasi($id)
    {
    
    $menu = \App\Models\Product::findOrFail($id);
    return view('user.order.konfirmasi', compact('menu'));
    }

    // Detail Pastry (tambahan)
    public function detailPastry($id)
    {
        $menu = Menu::findOrFail($id);
        return view('user.menu.detail-pastry', compact('menu'));
    }
}