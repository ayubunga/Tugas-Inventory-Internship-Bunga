<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'nama_barang' => 'Laptop',
            'harga' => 15000000,
            'stok' => 10,
            'category_id' => 1,
        ]);

        Product::create([
            'nama_barang' => 'Indomie',
            'harga' => 3000,
            'stok' => 200,
            'category_id' => 2,
        ]);
    }
}