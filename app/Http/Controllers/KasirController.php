<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        $kasir = User::all();
        return view('home.kasir.index', compact('kasir'));
    }

    public function create()
    {
        return view('home.kasir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:5'
        ]);

        User::create([
            'nama'     => $request->nama,
            'email'    => $request->email,
            'password' => bcrypt($request->password)
        ]);

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kasir = User::findOrFail($id);
        return view('home.kasir.edit', compact('kasir'));
    }

    public function update(Request $request, $id)
    {
        $kasir = User::findOrFail($id);

        $request->validate([
            'nama'  => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id,
        ]);

        // Kalau password diisi, update password juga
        if ($request->password) {
            $kasir->update([
                'nama'     => $request->nama,
                'email'    => $request->email,
                'password' => bcrypt($request->password),
            ]);
        } else {
            $kasir->update([
                'nama'  => $request->nama,
                'email' => $request->email,
            ]);
        }

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user=User::findOrFail($id);
        $user->delete();
        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil dihapus.');
    }
}
