<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    // tampil data
    public function index()
    {
        $data = Mahasiswa::all();
        return view('tampil', compact('data'));
    }

    // form input
    public function create()
    {
        return view('input');
    }

    // simpan data (replace proses.php)
    public function store(Request $request)
    {
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'domisili' => $request->domisili
        ]);

        return redirect('/mahasiswa');
    }
}
