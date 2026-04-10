<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Ngasih izin biar sistem bisa nyimpen data pesanan dan status pembayarannya
    protected $fillable = [
        'user_id', 
        'status', 
        'total_price', 
        'payment_url'
    ];

    // Relasi: Satu pesanan ini punya siapa? (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu pesanan isinya barang apa aja? (OrderItems)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}