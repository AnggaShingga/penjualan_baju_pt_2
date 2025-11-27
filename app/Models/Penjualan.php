<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nobon',
        'pelanggan_id',
        'kasir_id',
        'total',
        'diskon',
        'tanggal',
        'total_diskon',
        'total_akhir',
        'bayar',
        'kembali',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function detail_penjualans()
    {
        return $this->hasMany(DetailPenjualan::class);
    }


    public function produk()
    {
        return $this->belongsToMany(Produk::class, 'detail_penjualans', 'penjualan_id', 'produk_id')
                    ->withPivot('jumlah', 'subtotal');
    }

    public function Kasir()
    {
        return $this->belongsTo(User::class,'kasir_id');
    }
}
