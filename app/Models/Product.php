<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Ngasih izin buat ngisi data produk dari web (Biar nggak error kayak kategori tadi)
    protected $fillable = [
        'category_id', 
        'name', 
        'price', 
        'stock', 
        'description', 
        'image'
    ];

    // Ngajarin Laravel cara nyambungin Produk ke Kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}