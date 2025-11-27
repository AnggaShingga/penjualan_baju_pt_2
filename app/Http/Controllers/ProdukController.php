<?php
namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('home.produk.index', compact('produk'));
    }

    public function create()
    {
        return view('home.produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'image|mimes:jpg,jpeg,png|max:2048',
            'nama_produk' => 'required',
            'ukuran' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required',
        ]);

        $data = $request->all();

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $fileName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('uploads/produk'), $fileName);
            $data['gambar'] = $fileName;
        }

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('home.produk.edit', compact('produk'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'gambar' => 'image|mimes:jpg,jpeg,png|max:2048',
            'nama_produk' => 'required',
            'ukuran' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required',
        ]);

        $data = $request->all();

        // Jika upload gambar baru
        if ($request->hasFile('image')) {
            // hapus gambar lama
            if ($produk->gambar && file_exists(public_path('public/image' . $produk->gambar))) {
                unlink(public_path('public/image' . $produk->gambar));
            }

            $fileName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('public/image'), $fileName);
            $data['gambar'] = $fileName;
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy($id)
    {

         $produk = Produk::findOrFail($id);
        // Hapus gambar jika ada
        if ($produk->gambar && file_exists(public_path('uploads/produk/' . $produk->gambar))) {
            unlink(public_path('uploads/produk/' . $produk->gambar));
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }
}
