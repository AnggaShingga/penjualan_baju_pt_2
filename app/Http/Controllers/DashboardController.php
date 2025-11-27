<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\User;
class DashboardController extends Controller
{
   public function index()
   {
    $total_produk = Produk::count();
    $total_penjualan = Penjualan::count();
    $total_pelanggan = Pelanggan::count();
    $total_user = User::count();

    return view("home.dashboard", compact('total_produk','total_penjualan','total_pelanggan','total_user'));
   }

}
