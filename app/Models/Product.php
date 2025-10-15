<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 🟣 tambahkan ini

class Product extends Model
{
    use HasFactory, SoftDeletes; // 🟢 tambahkan SoftDeletes di sini

    protected $fillable = [
        'nama_barang',
        'harga',
        'stok',
        'category_id',
    ];

    // Relasi ke Category
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
