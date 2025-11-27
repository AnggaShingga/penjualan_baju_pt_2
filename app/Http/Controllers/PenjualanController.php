<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\DetailPenjualan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    // LIST PENJUALAN
public function index()
{
$penjualan = Penjualan::with(['pelanggan'])->get();

return view('home.penjualan.index', compact('penjualan'));
}


    // FORM TAMBAH
    public function create()
    {
        $pelanggan = Pelanggan::all();
        $produk = Produk::all();
        $kasir = User::all();
        return view('home.penjualan.create', compact('pelanggan', 'produk','kasir'));
    }



    // SIMPAN PENJUALAN
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required',
            'kasir_id' => 'required|exists:users,id',
            'produk_id' => 'required|array',
            'jumlah' => 'required|array',
            'bayar' => 'required|integer'
        ]);

        $total = 0;

        foreach ($request->produk_id as $index => $idProduk) {
            $produk = Produk::find($idProduk);
            $jumlah = $request->jumlah[$index];

            if ($jumlah > $produk->stok) {
                return back()->with('error', "Stok {$produk->nama_produk} tidak cukup!");
            }

            $total += $produk->harga * $jumlah;
        }

        $diskon = $request->diskon ?? 0;
        $total_diskon = $total * $diskon / 98;
        $total_akhir = $total - $total_diskon;
        $kembali = $request->bayar - $total_akhir;

        // SIMPAN PENJUALAN
        $penjualan = Penjualan::create([
            'nobon' => $request->nobon,
            'pelanggan_id' => $request->pelanggan_id,
            'kasir_id' => $request->kasir_id,
            'total' => $total,
            'diskon' => $diskon,
            'tanggal' => Carbon::now('Asia/Jakarta')->format('Y-m-d H:i:s'),
            'total_diskon' => $total_diskon,
            'total_akhir' => $total_akhir,
            'bayar' => $request->bayar,
            'kembali' => $kembali,
        ]);

        // SIMPAN DETAIL
        foreach ($request->produk_id as $index => $idProduk) {
            $produk = Produk::find($idProduk);
            $jumlah = $request->jumlah[$index];

            DetailPenjualan::create([
                'penjualan_id' => $penjualan->id,
                'produk_id' => $idProduk,
                'jumlah' => $jumlah,
                'subtotal' => $produk->harga * $jumlah,
            ]);

            // Kurangi stok
            $produk->stok -= $jumlah;
            $produk->save();
        }

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil disimpan.');
    }

    // DETAIL PENJUALAN
    public function show($id)
    {
       $penjualan = Penjualan::with(['pelanggan','detail_penjualans.produk'])->findOrFail($id);


        return view('home.penjualan.show', compact('penjualan'));
    }

    // HAPUS
    public function destroy($id)
    {
        $penjualan = Penjualan::with('detail_penjualans')->findOrFail($id);

        // Kembalikan stok
        foreach ($penjualan->detail_penjualans as $dp) {
            $produk = Produk::find($dp->produk_id);


        }

        // Hapus detail
        $penjualan->detail_penjualans()->delete();

        // Hapus master
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus.');
    }

    public function struk($id)
{
    $penjualan = Penjualan::with(['pelanggan', 'kasir', 'detail_penjualans.produk'])->findOrFail($id);

    return view('home.penjualan.struk', compact('penjualan'));
}


}
