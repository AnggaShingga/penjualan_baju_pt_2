<?php

namespace App\Http\Controllers;
use App\Models\Kasir;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        $Kasir = Kasir::all();
        if ( Auth::check()) {
            return redirect('/dashboard')->with('success','Login Berhasil');
        } else {
            return view('/login');
        }
    }

public function actionLogin(Request $request)
{
    $data = [
        'nama' => $request->nama,
        'email' => $request->email,
        'password' => $request->password,
    ];

    if (Auth::Attempt($data)) {
        return redirect('/dashboard')->with('success','Login Berhasil!!');
    } else {
        return redirect('/login')->with('error','Login Gagal!!');
    }



}



     public function actionLogout()
    {
        Auth::logout();
        return redirect('login')->with('success','Logout Berhasil!!');
    }
}
