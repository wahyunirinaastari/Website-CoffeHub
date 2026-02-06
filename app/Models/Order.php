<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; //Mendefinisikan lokasi folder file ini sesuai standar Laravel
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_id', 
        'items', 
        'total_price', 
        'status'
    ];

    // Relasi: Pesanan ini dimiliki oleh seorang pelanggan
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}