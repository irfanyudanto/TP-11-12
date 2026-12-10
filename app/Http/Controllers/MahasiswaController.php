<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // Menampilkan halaman form
    public function index()
    {
        return view('form');
    }

    // Menyimpan data ke Session
    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required'
        ]);

        session([
            'nama' => $request->nama,
            'nim' => $request->nim
        ]);

        return redirect('/hasil');
    }

    // Menampilkan data dari Session
    public function hasil()
    {
        return view('hasil');
    }
}
