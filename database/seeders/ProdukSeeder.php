<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Membuat data produk dummy
        Produk::create([
            'gambar' => 'produk_putih1.jpg',
            'nama_produk' => 'T-shirt motif Kalajengking',
            'ukuran' => 'M',
            'harga' => 100000,
            'stok' => 50,
        ]);

        Produk::create([
            'gambar' => 'produk_putih2.jpg',
            'nama_produk' => 'T-shirt BORN FREE',
            'ukuran' => 'L',
            'harga' => 150000,
            'stok' => 30,
        ]);

        Produk::create([
            'gambar' => 'produk_putih3.jpg',
            'nama_produk' => 'T-shirt TREE HUMAN',
            'ukuran' => 'S',
            'harga' => 200000,
            'stok' => 100,
        ]);

        Produk::create([
            'gambar' => 'produk_hitam2.jpg',
            'nama_produk' => 'T-shirt FIZGEE ',
            'ukuran' => 'XL',
            'harga' => 250000,
            'stok' => 20,
        ]);

        Produk::create([
            'gambar' => 'produk_hitam1.jpg',
            'nama_produk' => 'T-shirt ART 707',
            'ukuran' => 'M',
            'harga' => 300000,
            'stok' => 10,
        ]);
    }
}
