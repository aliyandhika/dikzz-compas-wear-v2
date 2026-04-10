<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Ini baris kodenya buat ngasih izin masukin nama kategori
    protected $fillable = ['name']; 
}