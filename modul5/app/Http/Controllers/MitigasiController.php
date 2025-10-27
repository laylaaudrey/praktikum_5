<?php

namespace App\Http\Controllers;
use App\Models\Mitigasi;
use Illuminate\Http\Request;

class MitigasiController extends Controller
{
    // Tampilkan form input
    public function formulir()
    {
        return view('formulir');
    }

    // Simpan data dari form
    public function save(Request $request)
    {
        Mitigasi::create([
            'nama' => $request->nama,
            'lokasi' => $request->lokasi,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return "Data berita berhasil dikirim!";
    }

    // Tampilkan daftar mitigasi
    public function daftar()
    {
        $data = Mitigasi::all();
        return view('mitigasi', ['Mitigasi' => $data]);
    }
}
