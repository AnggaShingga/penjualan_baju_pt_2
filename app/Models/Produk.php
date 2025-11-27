<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'gambar',
        'nama_produk',
        'ukuran',
        'harga',
        'stok',
    ];

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class,'detail_penjualan');
    }
}
