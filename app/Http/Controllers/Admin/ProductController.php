<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product; // Pastikan model Product sudah dibuat
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar semua produk kopi.
     */
    public function index()
    {
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Menyimpan data menu baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required',
            'kategori'  => 'required|in:Minuman,Makanan',
            'harga'     => 'required|numeric',
            'deskripsi' => 'required',
            'gambar'    => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);


        
        // Proses Upload Gambar
        
        $path = $request->file('gambar')->store('products', 'public');

        Product::create([
            'nama_menu' => $request->nama_menu,
            'kategori'  => $request->kategori,
            'harga'     => $request->harga,
            'deskripsi' => $request->deskripsi,
            'gambar'    => $path,
        ]);

        return redirect()->route('admin.products.create')->with('success', 'Menu berhasil ditambahkan!');
            return view('admin.products.create');
    }

    /**
     * Memperbarui data menu yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'nama_menu' => 'required',
            'kategori'  => 'required',
            'harga'     => 'required|numeric',
            'deskripsi' => 'required',
            'gambar'    => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = [
            'nama_menu' => $request->nama_menu,
            'kategori'  => $request->kategori,
            'harga'     => $request->harga,
            'deskripsi' => $request->deskripsi,
        ];

        // Jika ada upload gambar baru, hapus gambar lama dan simpan yang baru
        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Menu berhasil diperbarui!');
    }

    /**
     * Menghapus menu dari database.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Hapus file gambar dari folder storage
        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Menu berhasil dihapus!');
    }

    /**
     * Menampilkan form untuk menambah produk baru.
     */
    public function create()
    {
        return view('admin.products.create');
    }
}