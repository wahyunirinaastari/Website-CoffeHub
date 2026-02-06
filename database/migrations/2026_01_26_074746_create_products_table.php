<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('nama_menu');
            $table->string('gambar')->nullable();
            $table->enum('kategori', ['Minuman', 'Makanan']);
            $table->integer('harga');
            $table->text('deskripsi');
            $table->timestamps();
        });
    }


    public function get_where_data_pemesanan($user_id): mixed
{
    // Memilih kolom dari tabel orders dan nama/harga dari tabel products
    $this->db->select('orders.*, products.name as product_name, products.price');
    $this->db->from('orders');
    
    // Melakukan JOIN: menghubungkan product_id di tabel orders dengan id di tabel products
    $this->db->join('products', 'orders.product_id = products.id');
    
    // Filter berdasarkan ID pengguna agar hanya pesanan milik user tersebut yang muncul
    $this->db->where('orders.customer_id', $user_id);
    
    // Mengembalikan hasil dalam bentuk array
    return $this->db->get()->result_array();
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
