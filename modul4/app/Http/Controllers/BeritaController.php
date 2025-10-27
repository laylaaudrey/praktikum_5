<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeritaController extends Controller
{
    private $data = [
        [
            'judul' => 'banjir',
            'konten' => 'bl bla bla',
            'penulis' => 'admin3',
            'tanggal' => '06 Jun 2025 10:19'
        ]
    ];

    public function index()
    {
        $berita = $this->data;
        return view('berita.index', compact('berita'));
    }

    public function store(Request $request)
    {
        // contoh: hanya kembali ke halaman (belum simpan database)
        return redirect('/tubes')->with('success', 'Berita berhasil dikirim!');
    }
}
