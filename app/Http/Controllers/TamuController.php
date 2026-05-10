<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
    // Menampilkan halaman utama (Daftar Tamu)
    public function index()
    {
        $tamus = Tamu::latest()->get();
        return view('tamu.index', compact('tamus'));
    }

    // Menampilkan halaman form tambah tamu
    public function create()
    {
        return view('tamu.create');
    }

    // Menyimpan data tamu baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'instansi' => 'required',
            'tanggal_kunjungan' => 'required',
            'keperluan' => 'required',
            'nomor_kontak' => 'required'
        ]);

        Tamu::create($request->all());

        return redirect()->route('tamu.index');
    }

    // --- TAMBAHAN UNTUK FITUR EDIT ---

    // Menampilkan halaman form edit
    public function edit(Tamu $tamu)
    {
        return view('tamu.edit', compact('tamu'));
    }

    // Menyimpan perubahan data tamu
    public function update(Request $request, Tamu $tamu)
    {
        $request->validate([
            'nama' => 'required',
            'instansi' => 'required',
            'tanggal_kunjungan' => 'required',
            'keperluan' => 'required',
            'nomor_kontak' => 'required'
        ]);

        $tamu->update($request->all());

        return redirect()->route('tamu.index');
    }

    // --- AKHIR TAMBAHAN ---

    // Menghapus data tamu
    public function destroy(Tamu $tamu)
    {
        $tamu->delete();
        return back();
    }
}