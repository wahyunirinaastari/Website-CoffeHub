<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'session_id',
        'menu_id',
        'nama_menu',
        'harga',
        'quantity',
        'subtotal',
        'gambar'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}