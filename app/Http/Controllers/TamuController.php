<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\Http\Request;

class TamuController extends Controller
{
        // Tampilkan form input
public function form()
{
    return view('form-tamu');
}

// Simpan data dari form
public function simpan(Request $request)
{
    Tamu::create([
        'nama' => $request->nama,
        'nomor_kamar' => $request->nomor_kamar,
        'tanggal_cekin' => $request->tanggal_cekin,
        'tanggal_cekout' => $request->tanggal_cekout,
        'status_pembayaran' => $request->status_pembayaran,

    ]);
    return "Data Tamu berhasil disimpan!";
}

// Tampilkan daftar mahasiswa
public function daftar()
{
    $data = Tamu::all();
    return view('tamu', ['tamu' => $data]);
}

}
