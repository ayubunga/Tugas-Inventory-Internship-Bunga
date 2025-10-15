<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // 🟣 tambahkan ini

class Category extends Model
{
    use HasFactory, SoftDeletes; // 🟢 aktifkan soft delete

    protected $fillable = ['nama_kategori'];

    // Relasi ke Product
    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }
}
